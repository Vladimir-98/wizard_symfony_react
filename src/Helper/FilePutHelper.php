<?php

namespace App\Helper;

trait FilePutHelper
{
    /**
     * @param string $message
     * @param string $file_name
     * @param array|null $context
     */
    public static function log(
        string $message,
        string $file_name = 'another',
        ?array $context = null
    ): void
    {
        $logMessage = "[" . date('Y-m-d H:i:s') . "] $message\n";

        if (is_array($context)) {
            foreach ($context as $key => $value) {
                $logMessage .= "$key: " . print_r($value, true) . "\n";
            }
        }

        $date = date('m-d');
        $logDir = __DIR__ . '/../../var/log';

        if (!is_dir($logDir)) {
            mkdir($logDir, 0777, true);
        }

        file_put_contents(
            "$logDir/$file_name-$date.log",
            print_r($logMessage, true) . PHP_EOL,
            FILE_APPEND
        );
    }
}
