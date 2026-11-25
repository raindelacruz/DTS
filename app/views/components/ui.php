<?php
// Presentation-only helpers. No authorization or workflow decisions belong here.
function dtsUiEscape($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function dtsUiUrl($value)
{
    $value = (string) $value;
    if (preg_match('/[\x00-\x20\\\\]/', $value)) {
        return '#';
    }
    if (str_starts_with($value, '#') || (str_starts_with($value, '/') && !str_starts_with($value, '//'))) {
        return dtsUiEscape($value);
    }
    if (defined('URLROOT') && str_starts_with($value, rtrim(URLROOT, '/') . '/')) {
        return dtsUiEscape($value);
    }
    return '#';
}
function dtsUiFieldName($value)
{
    if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*(?:\[\])?$/D', (string) $value)) {
        throw new InvalidArgumentException('Invalid UI field name.');
    }
    return dtsUiEscape($value);
}
