<?php
use App\Enums\BillingTypeEnum;
use App\Enums\IntervalTypeEnum;
use App\Enums\SummationMethodEnum;
use Illuminate\Http\UploadedFile;

function do_table_action($label = '', $icon = '', $attributes = []) {
    // Start building the button HTML
    $html = '<a';

    // Add href attribute if provided
    if (isset($attributes['href'])) {
        $html .= ' href="' . $attributes['href'] . '"';
        unset($attributes['href']); // Remove href from attributes array
    }

    // Add class attribute with default and custom classes
    $classes = 'font-medium text-gray-700 hover:no-underline me-2';
    if (isset($attributes['class'])) {
        $classes .= ' ' . $attributes['class'];
        unset($attributes['class']); // Remove class from attributes array
    }
    $html .= ' class="' . $classes . '"';

    // Add other provided attributes
    foreach ($attributes as $key => $value) {
        $html .= ' ' . $key . '="' . $value . '"';
    }

    // Close opening tag and add icon if specified
    $html .= '>';
    if (!empty($icon)) {
        $html .= '<i class="' . $icon . ' mx-.5"></i>';
    }

    // Add label text
    $html .= $label;

    // Close the anchor tag
    $html .= '</a>';

    return $html;
}


if (!function_exists('str_slug')) {
    /**
     * Generate a URL friendly "slug" from a given string.
     *
     * @param  string  $title
     * @param  string  $separator
     * @param  string|null  $language
     * @return string
     */
    function str_slug($title, $separator = '-', $language = 'en')
    {
        $title = mb_strtolower($title, 'UTF-8');

        // Replace non-alphanumeric characters with the separator
        $title = preg_replace('/[^\p{L}\p{Nd}]+/u', $separator, $title);

        // Trim the separator from the beginning and end of the string
        $title = trim($title, $separator);

        // Convert spaces to the separator
        $title = str_replace(' ', $separator, $title);

        // Handle multibyte characters based on the specified language
        if ($language === 'en') {
            // Replace accented characters with their non-accented counterparts
            $title = strtr($title, 'ÀÁÂÃÄÅàáâãäåÒÓÔÕÖØòóôõöøÈÉÊËèéêëÇçÌÍÎÏìíîïÙÚÛÜùúûüÝŸýÿ', 'AAAAAAaaaaaaOOOOOOooooooEEEEeeeeCcIIIIiiiiUUUUuuuuYYyy');

            // Remove any remaining non-ASCII characters
            $title = preg_replace('/[^-A-Za-z0-9]+/', '', $title);
        }

        // Lowercase the entire string
        $title = mb_strtolower($title, 'UTF-8');

        return $title;
    }
}

if (!function_exists('generate_password')) {
    /**
     * Generate a Strong Password from a given length and strong.
     *
     * @param  integer  $length | Default 12
     * @param  boolean  $strong
     * @return string
     */
    function generate_password($length = 12, $strong = true)
    {
        // Define character sets
        $lowercase = 'abcdefghijklmnopqrstuvwxyz';
        $uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $numeric = '0123456789';
        $special = '!@#$%^&*()-_';

        // Define character set based on strength
        $characters = '';
        if ($strong) {
            $characters .= $lowercase . $uppercase . $numeric . $special;
        } else {
            $characters .= $lowercase . $uppercase . $numeric;
        }

        // Get the total number of characters allowed
        $char_length = strlen($characters);

        // Initialize the password variable
        $password = '';

        // Generate random characters to create the password
        for ($i = 0; $i < $length; $i++) {
            $password .= $characters[rand(0, $char_length - 1)];
        }

        return $password;
    }
}

/**
 * json_is_valid
 * @param $string
 * @return bool
 */
if(!function_exists('json_is_valid')){
    function json_is_valid($string) {
        if (!is_string($string)) {
            return false;
        }

        json_decode($string);
        return (json_last_error() === JSON_ERROR_NONE);
    }
}

if (!function_exists('uploadImage')) {
    function uploadImage(UploadedFile $file, $folder = 'uploads') {
      $filename = uniqid() . '.' . $file->getClientOriginalExtension();
  
      $destinationPath = public_path($folder);
  
      if (!file_exists($destinationPath)) {
        mkdir($destinationPath, 0755, true);
      }
  
      $file->move($destinationPath, $filename);
  
      $path = $folder . '/' . $filename;
  
      return $path;
    }
  }