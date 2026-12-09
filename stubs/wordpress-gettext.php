<?php

declare(strict_types=1);

/**
 * Signature of the WordPress gettext functions as pollora/i18n uses them, for static analysis only.
 *
 * `php-stubs/wordpress-stubs` 7.2 types the strings of these functions as `literal-string`, which suits code
 * that writes its texts in the call so that a tool can extract them. This package is the other half: it
 * translates, at run time, the texts that a project declared with `new Translatable('...')`, and the project
 * is where they are written and extracted. The functions accept any string, as WordPress itself does.
 */

/**
 * @param  string  $text  Text to translate.
 * @param  string  $domain  Text domain.
 * @return string Translated text.
 */
function __($text, $domain = 'default'): string {}

/**
 * @param  string  $text  Text to translate.
 * @param  string  $context  Context information for the translators.
 * @param  string  $domain  Text domain.
 * @return string Translated text.
 */
function _x($text, $context, $domain = 'default'): string {}

/**
 * @param  string  $singular  Singular form to be localized.
 * @param  string  $plural  Plural form to be localized.
 * @param  string|null  $domain  Text domain.
 * @return array{0: string, 1: string, singular: string, plural: string, context: null, domain: string|null}
 */
function _n_noop($singular, $plural, $domain = null): array {}

/**
 * @param  string  $singular  Singular form to be localized.
 * @param  string  $plural  Plural form to be localized.
 * @param  string  $context  Context information for the translators.
 * @param  string|null  $domain  Text domain.
 * @return array{0: string, 1: string, 2: string, singular: string, plural: string, context: string, domain: string|null}
 */
function _nx_noop($singular, $plural, $context, $domain = null): array {}
