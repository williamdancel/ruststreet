<?php
namespace App\Services;

class ProfanityService
{
    protected array $words;
    protected string $mask;
    protected bool $strict;

    public function __construct()
    {
        $this->words  = config('profanity.words', []);
        $this->mask   = config('profanity.mask', '*');
        $this->strict = config('profanity.strict', false);
    }

    public function clean(string $text): string
    {
        foreach ($this->words as $word) {
            $pattern = $this->strict
                ? '/' . preg_quote($word, '/') . '/i'
                : '/\b' . preg_quote($word, '/') . '\b/i';

            $text = preg_replace_callback($pattern, function ($matches) {
                $matched = $matches[0];
                $len     = mb_strlen($matched);
                // Keep first and last letter, mask the middle
                if ($len <= 2) {
                    return str_repeat($this->mask, $len);
                }
                return mb_substr($matched, 0, 1)
                    . str_repeat($this->mask, $len - 2)
                    . mb_substr($matched, -1);
            }, $text);
        }

        return $text;
    }

    public function hasProfanity(string $text): bool
    {
        foreach ($this->words as $word) {
            $pattern = $this->strict
                ? '/' . preg_quote($word, '/') . '/i'
                : '/\b' . preg_quote($word, '/') . '\b/i';

            if (preg_match($pattern, $text)) {
                return true;
            }
        }

        return false;
    }
}