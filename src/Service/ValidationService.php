<?php

namespace App\Service;

class ValidationService
{
    /**
     * Valid roles allowed in the system
     */
    private const VALID_ROLES = ['admin', 'user'];

    /**
     * Validate and normalize email format
     * Modifies $email by reference to return normalized value
     */
    public function validateEmail(string &$email): ?string
    {
        $email = strtolower(trim($email));
        
        if (empty($email)) {
            return 'Email cannot be empty';
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'Invalid email format';
        }
        
        return null;
    }

    /**
     * Validate and normalize name
     * Modifies $name by reference to return normalized value
     */
    public function validateName(string &$name): ?string
    {
        $name = trim($name);
        
        if (empty($name)) {
            return 'Name cannot be empty';
        }
        
        if (strlen($name) < 2) {
            return 'Name must be at least 2 characters long';
        }
        
        if (strlen($name) > 255) {
            return 'Name cannot exceed 255 characters';
        }
        
        return null;
    }

    /**
     * Validate and normalize role
     * Modifies $role by reference to return normalized value
     */
    public function validateRole(string &$role): ?string
    {
        $role = strtolower(trim($role));
        
        if (!in_array($role, self::VALID_ROLES)) {
            return 'Invalid role. Allowed values: ' . implode(', ', self::VALID_ROLES);
        }
        
        return null;
    }

    /**
     * Validate password strength
     */
    public function validatePassword(string $password): ?string
    {
        if (empty($password)) {
            return 'Password cannot be empty';
        }
        
        if (strlen($password) < 8) {
            return 'Password must be at least 8 characters long';
        }
        
        if (strlen($password) > 72) {
            return 'Password cannot exceed 72 characters';
        }
        
        // Check for at least one letter and one number
        if (!preg_match('/[a-zA-Z]/', $password)) {
            return 'Password must contain at least one letter';
        }
        
        if (!preg_match('/[0-9]/', $password)) {
            return 'Password must contain at least one number';
        }
        
        return null;
    }

    /**
     * Validate and normalize description (optional field)
     * Modifies $description by reference to return normalized value
     */
    public function validateDescription(?string &$description): ?string
    {
        if ($description === null) {
            return null;
        }
        
        $description = trim($description);
        
        if (strlen($description) > 10000) {
            return 'Description cannot exceed 10000 characters';
        }
        
        return null;
    }

    /**
     * Validate date format
     */
    public function validateDate(?string $date): ?string
    {
        if ($date === null || $date === '') {
            return null;
        }
        
        $date = trim($date);
        
        // Try to parse the date
        $dateTime = \DateTime::createFromFormat('Y-m-d H:i:s', $date);
        if ($dateTime === false) {
            $dateTime = \DateTime::createFromFormat('Y-m-d', $date);
        }
        
        if ($dateTime === false) {
            return 'Invalid date format. Use YYYY-MM-DD or YYYY-MM-DD HH:MM:SS';
        }
        
        return null;
    }

    /**
     * Validate and normalize task status
     * Modifies $status by reference to return normalized value
     */
    public function validateTaskStatus(string &$status): ?string
    {
        $validStatuses = ['pending', 'in_progress', 'completed', 'cancelled'];
        $status = strtolower(trim($status));
        
        if (!in_array($status, $validStatuses)) {
            return 'Invalid status. Allowed values: ' . implode(', ', $validStatuses);
        }
        
        return null;
    }

    /**
     * Validate and normalize title (similar to name validation)
     * Modifies $title by reference to return normalized value
     */
    public function validateTitle(string &$title): ?string
    {
        return $this->validateName($title);
    }

    /**
     * Get valid roles
     */
    public function getValidRoles(): array
    {
        return self::VALID_ROLES;
    }
}

