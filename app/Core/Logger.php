<?php

namespace MVC\Core;

/**
 * Logger Class - Handle error and debug logging
 */
class Logger
{
    private static ?self $instance = null;
    private string $logDir = '';
    private bool $debugMode;
    private bool $initialized = false;

    private function __construct()
    {
        $this->debugMode = defined('WP_DEBUG') && WP_DEBUG;
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Create log directory if not exists
     */
    private function ensureLogDirectory(): void
    {
        if (!is_dir($this->logDir)) {
            wp_mkdir_p($this->logDir);
        }
    }

    /**
     * Schedule automatic log cleanup (runs once daily)
     */
    private function scheduleCleanup(): void
    {
        if (!wp_next_scheduled('mvc_logger_cleanup')) {
            wp_schedule_event(time(), 'daily', 'mvc_logger_cleanup');
        }

        add_action('mvc_logger_cleanup', [$this, 'clearOldLogs']);
    }

    /**
     * Lazily initialize logger runtime resources only when needed.
     */
    private function initializeIfNeeded(): bool
    {
        if (!$this->debugMode) {
            return false;
        }

        if ($this->initialized) {
            return true;
        }

        $this->logDir = MVC_THEME_DIR . '/storage/logs';
        $this->ensureLogDirectory();
        $this->scheduleCleanup();
        $this->initialized = true;

        return true;
    }

    /**
     * Log a message
     */
    public function log(string $message, string $level = 'info', array $context = []): void
    {
        if (!$this->initializeIfNeeded()) {
            return;
        }

        $timestamp = current_time('Y-m-d H:i:s');
        $contextStr = !empty($context) ? ' | ' . json_encode($context) : '';
        $logMessage = "[{$timestamp}] [{$level}] {$message}{$contextStr}";

        $logFile = $this->logDir . '/' . date('Y-m-d') . '.log';
        error_log($logMessage . "\n", 3, $logFile);
    }

    /**
     * Log error
     */
    public function error(string $message, array $context = []): void
    {
        $this->log($message, 'ERROR', $context);
    }

    /**
     * Log warning
     */
    public function warning(string $message, array $context = []): void
    {
        $this->log($message, 'WARNING', $context);
    }

    /**
     * Log info
     */
    public function info(string $message, array $context = []): void
    {
        $this->log($message, 'INFO', $context);
    }

    /**
     * Log debug
     */
    public function debug(string $message, array $context = []): void
    {
        $this->log($message, 'DEBUG', $context);
    }

    /**
     * Log exception
     */
    public function exception(\Throwable $e): void
    {
        $this->log(
            $e->getMessage(),
            'EXCEPTION',
            [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]
        );
    }

    /**
     * Get log file contents
     */
    public function getLogContents(?string $date = null): string
    {
        if (!$this->initializeIfNeeded()) {
            return 'Logging is disabled because WP_DEBUG is off.';
        }

        $date = $date ?? date('Y-m-d');
        $logFile = $this->logDir . '/' . $date . '.log';

        if (!file_exists($logFile)) {
            return 'No logs for this date.';
        }

        return file_get_contents($logFile);
    }

    /**
     * Clear logs older than specified days
     * Auto-called daily via WordPress cron
     */
    public function clearOldLogs(int $days = 30): int
    {
        if (!$this->initializeIfNeeded()) {
            return 0;
        }

        $deleted = 0;
        $threshold = time() - ($days * 86400);

        if (!is_dir($this->logDir)) {
            return 0;
        }

        $files = glob($this->logDir . '/*.log');
        if (empty($files)) {
            return 0;
        }

        foreach ($files as $file) {
            if (filemtime($file) < $threshold) {
                unlink($file);
                $deleted++;
            }
        }

        return $deleted;
    }
}
