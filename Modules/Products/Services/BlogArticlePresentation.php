<?php

namespace Modules\Products\Services;

use GuzzleHttp\Psr7\Uri;
use GuzzleHttp\Psr7\UriResolver;
use HTMLPurifier;
use HTMLPurifier_Config;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Modules\Products\Models\BLogs;

final class BlogArticlePresentation
{
    public const SITE_NAME = 'Thép Xanh Nam Định FC';

    public static function describe(BLogs $article): array
    {
        $canonicalUrl = route('get.blog.detail', $article->slug);
        $authorName = trim((string) ($article->admin->name ?? ''));
        $authorAvatar = render_url_upload((string) ($article->admin->logo ?? '')) ?: asset('images/avatar-default-small.webp');
        $published = $article->created_at;
        $updated = $published && $article->updated_at && $article->updated_at->gt($published) ? $article->updated_at : null;
        $lead = self::plainText((string) $article->short_description);
        $body = (string) $article->content;
        $plainBody = self::plainText(preg_replace('~</(?:p|div|li|h[1-6])\s*>|<br\s*/?>~i', ' ', $body) ?? $body);
        $metaDescription = Str::limit($lead ?: ($plainBody ?: $article->title), 155, '…');
        $minutes = $plainBody !== '' ? max(1, (int) ceil(preg_match_all('/\S+/u', $plainBody) / 240)) : null;
        $cover = render_url_upload((string) $article->logo);
        $coverUrl = filled($cover) ? url($cover) : null;
        $body = self::removeOpeningCover($body, $coverUrl);
        $body = preg_replace('~(<\s*/?\s*)h1(?=[\s>])~i', '$1h2', $body) ?? $body;
        $shareImage = $coverUrl ?: self::firstImage($body, $canonicalUrl);
        $body = self::lazyImages($body);
        $tags = collect(explode('|', (string) $article->tag))->map(static fn ($tag) => trim($tag))->filter()
            ->unique(static fn ($tag) => mb_strtolower($tag))->values();

        return compact('canonicalUrl', 'authorName', 'authorAvatar', 'published', 'updated',
            'lead', 'metaDescription', 'minutes', 'coverUrl', 'shareImage', 'body', 'tags');
    }

    public static function previewBody(string $body, string $publicUrl): string
    {
        $config = HTMLPurifier_Config::createDefault();
        $config->set('Cache.DefinitionImpl', null);
        $config->set('HTML.Allowed', 'div[style],p[style],span[style],h2,h3,h4,h5,h6,strong,b,em,i,u,s,sub,sup,br,hr,ul,ol,li,'
            . 'blockquote,pre,code,a[href|title|target|rel],figure,figcaption,img[src|alt|width|height],'
            . 'table,caption,thead,tbody,tfoot,tr,th[colspan|rowspan|scope],td[colspan|rowspan]');
        $config->set('CSS.AllowedProperties', ['text-align', 'font-weight', 'font-style', 'text-decoration']);
        $config->set('HTML.TargetBlank', true);
        $config->set('URI.Base', $publicUrl);
        $config->set('URI.MakeAbsolute', true);
        $config->set('URI.AllowedSchemes', ['http' => true, 'https' => true, 'mailto' => true, 'tel' => true]);
        $definition = $config->getHTMLDefinition(true);
        $definition->addElement('figure', 'Block', 'Flow', 'Common');
        $definition->addElement('figcaption', 'Block', 'Flow', 'Common');

        return self::lazyImages((new HTMLPurifier($config))->purify($body));
    }

    private static function plainText(string $html): string
    {
        return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '');
    }

    private static function removeOpeningCover(string $body, ?string $coverUrl): string
    {
        $openingImagePattern = '~\A\s*<p\b[^>]*>\s*<img\b[^>]*?\ssrc\s*=\s*(["\'])(.*?)\1[^>]*>\s*</p>\s*~is';
        if (!$coverUrl || !preg_match($openingImagePattern, $body, $openingImage)) {
            return $body;
        }

        $openingUrl = url(html_entity_decode($openingImage[2], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $coverFile = basename(parse_url($coverUrl, PHP_URL_PATH) ?? '');
        $originalFile = preg_replace('/-\d{10}(?=\.[^.]+$)/', '', $coverFile);
        $sameUploadedFile = $originalFile !== $coverFile && strlen($originalFile) >= 24
            && $originalFile === basename(parse_url($openingUrl, PHP_URL_PATH) ?? '');

        return $openingUrl === $coverUrl || $sameUploadedFile ? substr($body, strlen($openingImage[0])) : $body;
    }

    private static function firstImage(string $body, string $url): ?string
    {
        preg_match_all('~<img\b[^>]*?\ssrc\s*=\s*(["\'])(.*?)\1~is', $body, $matches);
        $base = new Uri($url);
        foreach ($matches[2] as $source) {
            $source = trim(html_entity_decode($source, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if ($source === '' || $source[0] === '#') {
                continue;
            }

            try {
                $image = UriResolver::resolve($base, new Uri($source));
                if ($image->getHost() && in_array($image->getScheme(), ['http', 'https'], true)) {
                    return (string) $image->withFragment('');
                }
            } catch (InvalidArgumentException $invalidImage) {
                continue;
            }
        }

        return null;
    }

    private static function lazyImages(string $body): string
    {
        return preg_replace('~<img\b(?![^>]*\sloading\s*=)~i', '<img loading="lazy"', $body) ?? $body;
    }
}
