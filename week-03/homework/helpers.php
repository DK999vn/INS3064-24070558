<?php
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 03 - Homework 03 (Shared Helpers)
 * Date: 2026-12-19
 */

/**
 * Safely escape any scalar value for HTML output.
 */
function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Return allowed gender options for register.php.
 */
function genderOptions(): array
{
    return ['Male', 'Female', 'Other'];
}

/**
 * Return allowed programming language options for survey.php.
 */
function languageOptions(): array
{
    return ['PHP', 'JavaScript', 'Python', 'Java', 'C++', 'Other'];
}

/**
 * Return allowed experience level options for survey.php.
 */
function experienceOptions(): array
{
    return ['Beginner', 'Intermediate', 'Advanced'];
}

/**
 * Return allowed interest options for survey.php (at least 5 required).
 */
function interestOptions(): array
{
    return [
        'Web Development',
        'Mobile Apps',
        'Data Science',
        'Cybersecurity',
        'AI/ML',
        'Cloud Computing',
    ];
}
