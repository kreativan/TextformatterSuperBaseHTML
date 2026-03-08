# Textformatter Super Base HTML

ProcessWire Textformatter module by Ivan Milincic.

## Purpose

This formatter is intended for cleaning up HTML produced by WYSIWYG editors (CKEditor, TinyMCE, etc.). It:

1. Strips **all HTML tags** except those explicitly allowed in the module configuration.
2. Removes any `style` and `class` attributes from allowed tags.

By default the only permitted tags are `<p>`, `<ul>`, `<ol>` and `<li>` but you can add more via the module settings.

> **Note:** this formatter is purely structural. It does **not** validate or escape content and should be used only when the editor output is considered safe.

## Installation

Copy the `TextformatterSuperBaseHTML` folder into your site's `site/modules/` directory and visit **Modules > Refresh** in the admin.

Then install the `Textformatter Super Base HTML` module as you would any other Textformatter.

## Configuration

Within the module configuration you can supply a list of allowed tags, e.g.:

```
<p><strong><em><ul><ol><li><a>
```

Only those tags will be preserved. All others (including `<div>`, `<span>`, `<script>`, etc.) will be stripped.

Inline `style` and `class` attributes are always removed regardless of the allowed tags list.

## Example Usage

When assigned to a field, the formatter will execute every time the field is output. For example:

```php
// assume $page->body is a field using this formatter
echo $page->body; // you will receive HTML cleaned by the module
```

You can also test the formatter directly in code:

```php
$formatter = $modules->get('TextformatterSuperBaseHTML');
$raw = '<p class="foo" style="color:red">Hello <strong>world</strong>!</p><script>alert(1)</script>';
$formatter->format($raw);
echo $raw; // prints: <p>Hello <strong>world</strong>!</p>
```

## License

Same as ProcessWire itself (GNU GPL v2+).