<?php

namespace App\Helpers;

/**
 * Phone Helper Class
 * 
 * Provides utility functions for phone number handling.
 * Used for duplicate detection and phone number normalization.
 */
class PhoneHelper
{
    /**
     * Normalize phone number for duplicate detection.
     * 
     * Removes spaces, dashes, parentheses, and plus signs.
     * Keeps only digits.
     * 
     * Example:
     * "+91 98765-43210" becomes "919876543210"
     * "(987) 654-3210" becomes "9876543210"
     * 
     * @param string|null $phone The phone number to normalize
     * @return string The normalized phone number (digits only)
     */
    public static function normalize($phone)
    {
        if (empty($phone)) {
            return '';
        }

        // Remove spaces, dashes, parentheses, plus signs
        $normalized = preg_replace('/[\s\-\(\)\+]/', '', $phone);
        
        // Keep only digits
        $normalized = preg_replace('/[^0-9]/', '', $normalized);
        
        return $normalized;
    }

    /**
     * Mask phone number for display based on role settings.
     * 
     * If show_full_number is true, returns full number.
     * Otherwise, masks middle digits: 98765****10
     * 
     * @param string $phone The phone number to mask
     * @param bool $showFull Whether to show full number
     * @return string The masked or full phone number
     */
    public static function mask($phone, $showFull = true)
    {
        if (empty($phone)) {
            return '';
        }

        if ($showFull) {
            return $phone;
        }

        // Mask middle digits, show first 5 and last 2
        $length = strlen($phone);
        if ($length <= 7) {
            return str_repeat('*', $length);
        }

        $first = substr($phone, 0, 5);
        $last = substr($phone, -2);
        $middle = str_repeat('*', $length - 7);

        return $first . $middle . $last;
    }

    /**
     * Format phone number for display.
     * 
     * Formats 10-digit numbers as: (XXX) XXX-XXXX
     * 
     * @param string $phone The phone number to format
     * @return string The formatted phone number
     */
    public static function format($phone)
    {
        if (empty($phone)) {
            return '';
        }

        $normalized = self::normalize($phone);
        
        // Format 10-digit numbers
        if (strlen($normalized) === 10) {
            return '(' . substr($normalized, 0, 3) . ') ' . substr($normalized, 3, 3) . '-' . substr($normalized, 6);
        }

        return $phone;
    }
}

