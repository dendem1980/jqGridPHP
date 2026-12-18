<?php

class jqGrid_Utils
{
    /**
     * Supports any encoding
     * Not only utf-8, as official json_encode does
     *
     * Based on original 'php2js' function of Dmitry Koterov
     *
     * @static
     * @param  mixed $a
     * @return string
     */
    public static function jsonEncode($a = false)
    {
        if(is_null($a)) return 'null';
        if($a === false) return 'false';
        if($a === true) return 'true';

        #Numbers must stay numbers in JSON, not quoted strings
        if(is_int($a)) return (string)$a;

        if(is_float($a))
        {
            if(is_nan($a) or is_infinite($a)) return 'null';

            return str_replace(',', '.', strval($a));
        }

        if(is_string($a)) return self::jsonEncodeString($a);

        #Special internal data structure - no escaping
        if(is_object($a) and $a instanceof jqGrid_Data)
        {
            return strval($a);
        }

        if(is_object($a)) $a = (array)$a;

        if(!is_array($a)) return 'null';

        $isList = true;

        for($i = 0, reset($a); $i < count($a); $i++, next($a))
        {
            if(key($a) !== $i)
            {
                $isList = false;
                break;
            }
        }

        $result = array();

        if($isList)
        {
            foreach($a as $v)
            {
                $result[] = self::jsonEncode($v);
            }

            return '[ ' . implode(', ', $result) . ' ]';
        }
        else
        {
            foreach($a as $k => $v)
            {
                #Object keys are always strings in JSON even if PHP key is int
                $result[] = self::jsonEncodeString((string)$k) . ': ' . self::jsonEncode($v);
            }

            return '{ ' . implode(', ', $result) . ' }';
        }
    }

    /**
     * Encode string as JSON string literal
     *
     * Handles quotes, slashes, standard escapes, remaining control
     * characters and JS line separators U+2028/U+2029.
     *
     * @static
     * @param string $s
     * @return string
     */
    protected static function jsonEncodeString($s)
    {
        static $jsonReplaces = array(
            array("\\", "/", "\n", "\t", "\r", "\b", "\f", '"'),
            array('\\\\', '\\/', '\\n', '\\t', '\\r', '\\b', '\\f', '\"')
        );

        $s = str_replace($jsonReplaces[0], $jsonReplaces[1], (string)$s);

        #Other control characters (0x00-0x1f) must be \uXXXX escaped
        $s = preg_replace_callback('/[\x00-\x1f]/', function($m)
        {
            return sprintf('\\u%04x', ord($m[0]));
        }, $s);

        #JS line separators break string literals in older engines
        $s = str_replace(array("\xE2\x80\xA8", "\xE2\x80\xA9"), array('\\u2028', '\\u2029'), $s);

        return '"' . $s . '"';
    }

    /**
     * Check input string to contain only english letters, numbers and unserscore
     * The list of allowed characters might be extended
     *
     * @static
     * @throws jqGrid_Exception
     * @param $val - input string
     * @param string $additional - additional allowed characters
     * @return string
     */
    public static function checkAlphanum($val, $additional = '')
    {
        if($val === null or $val === '')
        {
            return $val;
        }

        if(!is_scalar($val) or !self::isAlphanum($val, $additional))
        {
            $shown = is_scalar($val) ? (string)$val : gettype($val);
            throw new jqGrid_Exception('Alphanum check failed on value: ' . $shown);
        }

        return (string)$val;
    }

    /**
     * Non-throwing version of checkAlphanum()
     *
     * @static
     * @param mixed $val
     * @param string $additional
     * @return bool
     */
    public static function isAlphanum($val, $additional = '')
    {
        static $mask = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789_';

        if(!is_scalar($val)) return false;

        $val = (string)$val;

        if($val === '') return true;

        return strspn($val, $mask . $additional) == strlen($val);
    }

    /**
     * Convert undescore to camel-case
     * Used to build function names
     *
     * @static
     * @param $prefix
     * @param $name
     * @return string
     */
    public static function uscore2camel($prefix, $name)
    {
        //underscores to camel
        $parts = explode('_', $name);
        $parts = array_map('ucfirst', $parts);

        return self::checkAlphanum($prefix . implode('', $parts));
    }

    /**
     * Callback for array_walk
     * PHP 5.2 does not support closures, so..
     *
     * @static
     * @param $arr
     * @param $enc_from
     * @param $enc_to
     * @return array
     */
    public static function arrayIconv($arr, $enc_from, $enc_to)
    {
        foreach($arr as $k => &$v)
        {
            if(is_array($v))
            {
                $v = self::arrayIconv($v, $enc_from, $enc_to);
            }
            elseif(is_string($v))
            {
                $v = iconv($enc_from, $enc_to, $v);
            }
        }

        return $arr;
    }
}