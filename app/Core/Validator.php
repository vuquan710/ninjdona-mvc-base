<?php

namespace MVC\Core;

/**
 * Validator Class - Input validation and sanitization
 */
class Validator {
    private array $errors = [];
    private array $data = [];
    
    public function __construct(array $data = []) {
        $this->data = $data;
    }
    
    /**
     * Validate required field
     */
    public function required(string $field, ?string $label = null): self {
        $label = $label ?? ucfirst($field);
        
        if (empty($this->data[$field])) {
            $this->errors[$field][] = "{$label} is required.";
        }
        
        return $this;
    }
    
    /**
     * Validate email
     */
    public function email(string $field, ?string $label = null): self {
        $label = $label ?? ucfirst($field);
        
        if (!isset($this->data[$field])) {
            return $this;
        }
        
        if (!is_email($this->data[$field])) {
            $this->errors[$field][] = "{$label} must be a valid email.";
        }
        
        return $this;
    }
    
    /**
     * Validate URL
     */
    public function url(string $field, ?string $label = null): self {
        $label = $label ?? ucfirst($field);
        
        if (!isset($this->data[$field])) {
            return $this;
        }
        
        if (!filter_var($this->data[$field], FILTER_VALIDATE_URL)) {
            $this->errors[$field][] = "{$label} must be a valid URL.";
        }
        
        return $this;
    }
    
    /**
     * Validate integer
     */
    public function integer(string $field, ?string $label = null): self {
        $label = $label ?? ucfirst($field);
        
        if (!isset($this->data[$field])) {
            return $this;
        }
        
        if (!is_numeric($this->data[$field]) || intval($this->data[$field]) != $this->data[$field]) {
            $this->errors[$field][] = "{$label} must be an integer.";
        }
        
        return $this;
    }
    
    /**
     * Validate numeric
     */
    public function numeric(string $field, ?string $label = null): self {
        $label = $label ?? ucfirst($field);
        
        if (!isset($this->data[$field])) {
            return $this;
        }
        
        if (!is_numeric($this->data[$field])) {
            $this->errors[$field][] = "{$label} must be numeric.";
        }
        
        return $this;
    }
    
    /**
     * Validate minimum length
     */
    public function minLength(string $field, int $length, ?string $label = null): self {
        $label = $label ?? ucfirst($field);
        
        if (!isset($this->data[$field])) {
            return $this;
        }
        
        if (strlen($this->data[$field]) < $length) {
            $this->errors[$field][] = "{$label} must be at least {$length} characters.";
        }
        
        return $this;
    }
    
    /**
     * Validate maximum length
     */
    public function maxLength(string $field, int $length, ?string $label = null): self {
        $label = $label ?? ucfirst($field);
        
        if (!isset($this->data[$field])) {
            return $this;
        }
        
        if (strlen($this->data[$field]) > $length) {
            $this->errors[$field][] = "{$label} must be no more than {$length} characters.";
        }
        
        return $this;
    }
    
    /**
     * Validate regex pattern
     */
    public function regex(string $field, string $pattern, ?string $label = null): self {
        $label = $label ?? ucfirst($field);
        
        if (!isset($this->data[$field])) {
            return $this;
        }
        
        if (!preg_match($pattern, $this->data[$field])) {
            $this->errors[$field][] = "{$label} format is invalid.";
        }
        
        return $this;
    }
    
    /**
     * Validate array of values
     */
    public function in(string $field, array $values, ?string $label = null): self {
        $label = $label ?? ucfirst($field);
        
        if (!isset($this->data[$field])) {
            return $this;
        }
        
        if (!in_array($this->data[$field], $values, true)) {
            $this->errors[$field][] = "{$label} is not valid.";
        }
        
        return $this;
    }
    
    /**
     * Check if validation passed
     */
    public function passes(): bool {
        return empty($this->errors);
    }
    
    /**
     * Check if validation failed
     */
    public function fails(): bool {
        return !$this->passes();
    }
    
    /**
     * Get all errors
     */
    public function getErrors(): array {
        return $this->errors;
    }
    
    /**
     * Get errors for a specific field
     */
    public function getFieldErrors(string $field): array {
        return $this->errors[$field] ?? [];
    }
    
    /**
     * Get first error for a field
     */
    public function getFirstError(string $field): string {
        $errors = $this->getFieldErrors($field);
        return $errors[0] ?? '';
    }
    
    /**
     * Get validated and sanitized data
     */
    public function validated(): array {
        $validated = [];
        
        foreach ($this->data as $key => $value) {
            if (!isset($this->errors[$key])) {
                $validated[$key] = is_string($value) ? sanitize_text_field($value) : $value;
            }
        }
        
        return $validated;
    }
}
