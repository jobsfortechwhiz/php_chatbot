<?php

class ContextOptimizer
{
    public static function build($question, $articles)
    {
        $paragraphs = [];

        foreach ($articles as $article) {

            $parts = self::splitParagraphs($article["content"]);

            foreach ($parts as $part) {

                $part = self::cleanParagraph($part);

                if ($part == "") {
                    continue;
                }

                $paragraphs[] = [

                    "title" => $article["title"],

                    "paragraph" => $part,

                    "score" => self::scoreParagraph(
                        $question,
                        $part,
                        $article
                    )

                ];

            }

        }

        usort($paragraphs, function ($a, $b) {

            return $b["score"] <=> $a["score"];

        });

        return self::buildContext($paragraphs);

    }

    private static function splitParagraphs($text)
    {
        $text = str_replace("\r", "", $text);

        $text = preg_replace("/\n{2,}/", "\n\n", $text);

        return preg_split("/\n\s*\n/", $text);

    }

    private static function cleanParagraph($text)
    {
        $text = strip_tags($text);

        $text = html_entity_decode($text);

        $text = preg_replace('/\s+/', ' ', $text);

        return trim($text);

    }

    private static function scoreParagraph($question, $paragraph, $article)
    {
        $score = 0;

        $question = strtolower($question);

        $paragraph = strtolower($paragraph);

        if (stripos($paragraph, $question) !== false) {
            $score += 150;
        }

        $words = preg_split('/\s+/', $question);

        foreach ($words as $word) {

            if (strlen($word) < 3) {
                continue;
            }

            if (stripos($paragraph, $word) !== false) {
                $score += 20;
            }

            if (stripos(strtolower($article["title"]), $word) !== false) {
                $score += 40;
            }

        }

        return $score;

    }

    private static function buildContext($paragraphs)
    {
        $context = "";

        $sources = [];

        $chars = 0;

        foreach ($paragraphs as $row) {

            if ($chars >= MAX_CONTEXT_CHARS) {
                break;
            }

            $block =
                "=====================\n" .
                $row["title"] . "\n" .
                "---------------------\n" .
                $row["paragraph"] . "\n\n";

            if (($chars + strlen($block)) > MAX_CONTEXT_CHARS) {
                break;
            }

            $context .= $block;

            $chars += strlen($block);

            if (!in_array($row["title"], $sources)) {
                $sources[] = $row["title"];
            }

        }

        return [

            "context" => $context,

            "sources" => $sources,

            "charCount" => $chars

        ];

    }
}