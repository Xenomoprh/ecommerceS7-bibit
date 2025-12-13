<?php

namespace App\Helpers;

class SecurityHelper
{
    /**
     * Sanitize text input - remove HTML tags dan dangerous content
     */
    public static function sanitizeText($text)
    {
        if (is_null($text)) {
            return null;
        }

        // Trim whitespace
        $text = trim($text);

        // Remove HTML tags
        $text = strip_tags($text);

        // Escape HTML entities
        $text = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');

        return $text;
    }

    /**
     * Sanitize HTML input - allow certain safe tags
     */
    public static function sanitizeHtml($html)
    {
        if (is_null($html)) {
            return null;
        }

        $html = trim($html);

        // Only allow safe tags
        $allowedTags = '<b><strong><i><em><u><br><p><h1><h2><h3><ul><ol><li><a><img>';

        $html = strip_tags($html, $allowedTags);

        // Remove potentially dangerous attributes
        $html = preg_replace('/<a[^>]*href="javascript:[^"]*"[^>]*>/i', '<a>', $html);
        $html = preg_replace('/<img[^>]*on\w+="[^"]*"[^>]*>/i', '<img>', $html);

        return $html;
    }

    /**
     * Validate email strictly
     */
    public static function validateEmail($email)
    {
        $email = trim($email);
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Validate URL
     */
    public static function validateUrl($url)
    {
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }

    /**
     * Validate phone number (Indonesia format)
     */
    public static function validatePhone($phone)
    {
        $phone = preg_replace('/[^0-9+]/', '', $phone);

        // Accept: +62xxx, 0xxx, 62xxx
        if (preg_match('/^(\+62|62|0)[0-9]{9,12}$/', $phone)) {
            return true;
        }

        return false;
    }

    /**
     * Sanitize filename
     */
    public static function sanitizeFilename($filename)
    {
        // Remove special characters
        $filename = preg_replace('/[^a-zA-Z0-9._-]/', '', $filename);

        // Remove multiple dots
        $filename = preg_replace('/\.+/', '.', $filename);

        // Remove starting/ending dots
        $filename = trim($filename, '.');

        return $filename;
    }

    /**
     * Generate random filename
     */
    public static function generateRandomFilename($extension)
    {
        return uniqid('file_') . '_' . time() . '.' . $extension;
    }

    /**
     * Validate file MIME type
     */
    public static function validateMimeType($file, $allowedMimes = [])
    {
        if (empty($allowedMimes)) {
            return true;
        }

        $mimeType = $file->getMimeType();

        return in_array($mimeType, $allowedMimes);
    }

    /**
     * Check for SQL injection patterns
     */
    public static function hasSqlInjectionPattern($input)
    {
        $sqlKeywords = [
            'union',
            'select',
            'insert',
            'update',
            'delete',
            'drop',
            'create',
            'alter',
            'exec',
            'execute',
            'script',
        ];

        $input = strtolower($input);

        foreach ($sqlKeywords as $keyword) {
            if (preg_match('/\b' . $keyword . '\b/', $input)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check for XSS patterns
     */
    public static function hasXssPattern($input)
    {
        $xssPatterns = [
            '/<script/i',
            '/javascript:/i',
            '/on\w+\s*=/i',
            '/<iframe/i',
            '/<object/i',
            '/<embed/i',
        ];

        foreach ($xssPatterns as $pattern) {
            if (preg_match($pattern, $input)) {
                return true;
            }
        }

        return false;
    }
}
