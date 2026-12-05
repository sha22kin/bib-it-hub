<?php

namespace App\Models;

use App\Models\Concerns\HasMediaPaths;
use App\Support\HtmlSanitizer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class BlogPost extends Model
{
    use HasMediaPaths;

    public const IMAGES = ['image', 'cover', 'gallery_1', 'gallery_2', 'author_avatar'];

    protected $fillable = [
        'slug', 'title', 'category', 'excerpt', 'image', 'cover', 'gallery_1', 'gallery_2', 'body', 'tags',
        'author_name', 'author_role', 'author_avatar', 'author_bio', 'is_featured', 'is_active', 'published_at',
    ];

    protected $casts = [
        'tags' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'published_at' => 'date',
    ];

    public function comments(): HasMany
    {
        return $this->hasMany(BlogComment::class, 'post', 'slug');
    }

    public function approvedComments(): HasMany
    {
        return $this->comments()->where('approved', true)->oldest();
    }

    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('published_at')->orderByDesc('id');
    }

    /** Visible on the site: switched on and not scheduled for later. */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('published_at')->orWhereDate('published_at', '<=', now()));
    }

    public function imageUrl(): string
    {
        return self::fileUrl($this->image) ?? asset('assets/img/blog/blog-grid-1.jpg');
    }

    public function coverUrl(): string
    {
        return self::fileUrl($this->cover) ?? self::fileUrl($this->image) ?? asset('assets/img/blog/blog-details-1.jpg');
    }

    public function avatarUrl(): string
    {
        return self::fileUrl($this->author_avatar) ?? asset('assets/img/blog/blog-avata-1.png');
    }

    public function dateLabel(): string
    {
        return ($this->published_at ?? $this->created_at)?->format('F j, Y') ?? '';
    }

    public function filterClass(): string
    {
        return 'cat-'.(Str::slug((string) $this->category) ?: 'other');
    }

    /** Bodies written in the rich-text editor are HTML; older ones use the plain-text markup. */
    public function hasHtmlBody(): bool
    {
        return Str::startsWith(ltrim((string) $this->body), '<');
    }

    /** HTML to load into the admin editor (old plain-text bodies are converted). */
    public function editorHtml(): string
    {
        return $this->hasHtmlBody() ? HtmlSanitizer::clean($this->body) : self::legacyToHtml((string) $this->body);
    }

    /**
     * The body as the template's markup: headings get the template class, lists get
     * check icons, quotes get the quote box ("-- Name" as last line = author) and
     * a "[gallery]" line shows the two gallery images (at the end if not placed).
     */
    public function bodyHtml(): string
    {
        $clean = HtmlSanitizer::clean($this->hasHtmlBody() ? $this->body : self::legacyToHtml((string) $this->body));
        $galleryDone = false;
        $out = '';

        if ($clean !== '') {
            $doc = new \DOMDocument;
            libxml_use_internal_errors(true);
            $doc->loadHTML('<?xml encoding="utf-8"?><div id="root">'.$clean.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
            libxml_clear_errors();
            $root = $doc->getElementById('root');
            $quote = []; // consecutive <blockquote> lines

            $flushQuote = function () use (&$quote, &$out) {
                if ($quote) {
                    $author = null;
                    if (count($quote) > 1 && preg_match('/^\s*(?:--|—)\s*(.+)$/u', html_entity_decode(strip_tags(end($quote))), $m)) {
                        array_pop($quote);
                        $author = e(trim($m[1]));
                    }
                    $out .= $this->quoteHtml(implode('<br>', $quote), $author);
                    $quote = [];
                }
            };

            foreach (iterator_to_array($root->childNodes) as $node) {
                $tag = $node instanceof \DOMElement ? strtolower($node->tagName) : '#text';
                if ($tag === 'blockquote') {
                    $quote[] = self::innerHtml($node);
                    continue;
                }
                $flushQuote();

                if ($tag === 'p' && trim($node->textContent) === '[gallery]') {
                    $out .= $this->galleryHtml();
                    $galleryDone = true;
                } elseif (in_array($tag, ['h2', 'h3', 'h4'], true)) {
                    $node->setAttribute('class', 'postbox__details-title post-'.$tag);
                    $out .= $doc->saveHTML($node);
                } elseif ($tag === 'ul') {
                    foreach ($node->getElementsByTagName('li') as $li) {
                        $icon = $doc->createElement('i');
                        $icon->setAttribute('class', 'fal fa-check');
                        $li->insertBefore($icon, $li->firstChild);
                    }
                    $out .= '<div class="postbox__details-checkmark">'.$doc->saveHTML($node).'</div>';
                } elseif ($tag === 'img') {
                    $out .= '<p>'.$doc->saveHTML($node).'</p>';
                } elseif ($tag !== '#text' || trim($node->textContent) !== '') {
                    $out .= $doc->saveHTML($node);
                }
            }
            $flushQuote();
        }

        $out = '<div class="postbox__details-title-box post-content pb-30">'.$out.'</div>';

        return $galleryDone ? $out : $out.$this->galleryHtml();
    }

    /** Old plain-text markup:  ## Heading   - item   > quote (last "-- Name")   [gallery] */
    public static function legacyToHtml(string $body): string
    {
        $blocks = preg_split('/\R\s*\R/', trim(str_replace("\r", '', $body)));
        $html = '';

        foreach ($blocks as $block) {
            $lines = array_values(array_filter(array_map('trim', explode("\n", $block)), 'strlen'));
            if (! $lines) {
                continue;
            }
            if ($lines === ['[gallery]']) {
                $html .= '<p>[gallery]</p>';
            } elseif (collect($lines)->every(fn ($l) => Str::startsWith($l, ['- ', '* ']))) {
                $html .= '<ul>'.collect($lines)->map(fn ($l) => '<li>'.e(substr($l, 2)).'</li>')->implode('').'</ul>';
            } elseif (Str::startsWith($lines[0], '>')) {
                $html .= collect($lines)->map(fn ($l) => '<blockquote>'.e(ltrim($l, '> ')).'</blockquote>')->implode('');
            } else {
                foreach ($lines as $l) {
                    $html .= Str::startsWith($l, '#') ? '<h4>'.e(ltrim($l, '# ')).'</h4>' : '<p>'.e($l).'</p>';
                }
            }
        }

        return $html;
    }

    private static function innerHtml(\DOMNode $node): string
    {
        $html = '';
        foreach ($node->childNodes as $child) {
            $html .= $node->ownerDocument->saveHTML($child);
        }

        return trim($html);
    }

    /** $text and $author are already-safe HTML. */
    private function quoteHtml(string $text, ?string $author): string
    {
        $html = view('partials.blog-quote', ['text' => '%%TEXT%%', 'author' => $author ? '%%AUTHOR%%' : null])->render();

        return str_replace(['%%TEXT%%', '%%AUTHOR%%'], [$text, (string) $author], $html);
    }

    private function galleryHtml(): string
    {
        $imgs = array_filter([self::fileUrl($this->gallery_1), self::fileUrl($this->gallery_2)]);
        if (! $imgs) {
            return '';
        }
        $out = '<div class="postbox__details-img-box d-flex mb-30">';
        foreach (array_values($imgs) as $i => $src) {
            $out .= '<div class="'.($i === 0 && count($imgs) > 1 ? 'mr-20 ' : '').'text-center"><img class="mb-20" src="'.e($src).'" alt="" /></div>';
        }

        return $out.'</div>';
    }
}
