<?php
namespace MatutinoFilms\AdminBundle\Utils;


class StringUtils
{
    public static function slugify($text)
    {
        // replace non letter or digits by -
        $text = preg_replace('~[^\\pL\d]+~u', '-', $text);
        // trim
        $text = trim($text, '-');
        // transliterate
        if (function_exists('iconv'))
        {
            $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        }
        // lowercase
        $text = strtolower($text);
        // remove unwanted characters
        $text = preg_replace('~[^-\w]+~', '', $text);
        if (empty($text))
        {
            return 'n-a';
        }
        return $text;
    }

    public static function username($text)
    {
        // replace non letter or digits by -
        $text = preg_replace('~[^\\pL\d]+~u', '.', $text);
        // trim
        $text = trim($text, '.');
        // lowercase
        $text = strtolower($text);
        // remove unwanted characters
        //$text = preg_replace('~[^-\w]+~', '', $text);
        if (empty($text))
        {
            return 'n-a';
        }
        return $text;
    }

    public static function length($value, $length, $suffix = '...')
    {
        if (strlen($value) > $length || $value == '') {
            $words = preg_split('/\s/', $value);
            $output = '';
            $i      = 0;
            while (1) {
                $length = strlen($output)+strlen($words[$i]);
                if ($length > $length) {
                    break;
                }
                else {
                    $output .= " " . $words[$i];
                    ++$i;
                }
            }
            $output .= $suffix;
        }
        else {
            $output = $value;
        }
        return $output;
    }
}