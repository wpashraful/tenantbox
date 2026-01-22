<?php

namespace App\Helpers;

use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class DateParser
{
    /**
     * Parse various date formats including Excel serial numbers
     * 
     * @param mixed $value
     * @return Carbon|null
     * @throws \Exception
     */
    public static function parse($value)
    {
        // 1. Handle null/empty
        if (empty($value)) {
            return null;
        }
        
        // 2. Handle Excel serial number (numeric value)
        if (is_numeric($value) && $value > 0) {
            try {
                // Excel serial numbers are typically between 1 (1900-01-01) and 50000+ (modern dates)
                if ($value > 1 && $value < 100000) {
                    $dateTime = ExcelDate::excelToDateTimeObject($value);
                    return Carbon::instance($dateTime);
                }
            } catch (\Exception $e) {
                // If Excel conversion fails, continue to other methods
            }
        }
        
        // 3. If already a Carbon instance, return it
        if ($value instanceof Carbon) {
            return $value;
        }
        
        // 4. Try multiple date formats
        $formats = [
            'Y-m-d',           // 2024-01-15
            'd/m/Y',           // 15/01/2024
            'm/d/Y',           // 01/15/2024
            'd-m-Y',           // 15-01-2024
            'm-d-Y',           // 01-15-2024
            'd/m/y',           // 15/01/24
            'm/d/y',           // 01/15/24
            'Y/m/d',           // 2024/01/15
            'd.m.Y',           // 15.01.2024
            'Y.m.d',           // 2024.01.15
        ];
        
        foreach ($formats as $format) {
            try {
                $date = Carbon::createFromFormat($format, trim($value));
                if ($date !== false) {
                    // Validate the parsed date is reasonable (not in distant past/future)
                    if ($date->year >= 1900 && $date->year <= 2100) {
                        return $date;
                    }
                }
            } catch (\Exception $e) {
                continue;
            }
        }
        
        // 5. Try Carbon's flexible parsing as last resort
        try {
            $date = Carbon::parse($value);
            // Validate the parsed date is reasonable
            if ($date->year >= 1900 && $date->year <= 2100) {
                return $date;
            }
        } catch (\Exception $e) {
            // Continue to throw exception below
        }
        
        // 6. If nothing worked, throw exception
        throw new \Exception("Unable to parse date: {$value}");
    }
    
    /**
     * Try to parse a date, return null on failure instead of throwing exception
     * 
     * @param mixed $value
     * @return Carbon|null
     */
    public static function tryParse($value)
    {
        try {
            return self::parse($value);
        } catch (\Exception $e) {
            return null;
        }
    }
}
