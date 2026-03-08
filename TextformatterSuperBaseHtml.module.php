<?php

/**
 * Textformatter Super Base HTML
 * @author  Ivan Milincic <hello@kreativan.dev>
 * @link https://kreativan.dev
 */

namespace ProcessWire;

class TextformatterSuperBaseHTML extends Textformatter implements ConfigurableModule {

  /**
   * stored config data
   * @var array
   */
  protected $data = [
    'allowedTags' => '<p><ul><ol><li>',
  ];

  public static function getModuleInfo() {
    return [
      'title' => 'Textformatter Super Base HTML',
      'version' => 1.0,
      'summary' => 'Strip unwanted HTML from WYSIWYG output; allows only configured tags and removes inline styles/classes.',
      'author' => 'Ivan Milincic',
      'href' => 'https://kreativan.dev',
      'icon' => 'code',
      'requires' => [],
    ];
  }

  public function __construct() {
    parent::__construct();
    // default allowed tags (can be overridden in module config)
    if (!isset($this->data['allowedTags'])) {
      $this->data['allowedTags'] = '<p><ul><ol><li>';
    }
  }

  /**
   * Strip disallowed tags and remove inline styles/classes.
   *
   * @param string &$str  input/output string (format is done in place)
   */
  public function format(&$str) {
    // first remove any tags that are not allowed
    $str = strip_tags($str, $this->data['allowedTags']);

    // strip style and class attributes (both double and single quoted)
    $str = preg_replace('/\s*(?:style|class)=\"[^\"]*\"/i', '', $str);
    $str = preg_replace("/\s*(?:style|class)=\'[^\']*\'/i", '', $str);

    // optional: collapse any leftover empty attributes or whitespace
    $str = preg_replace('/\s+>/', '>', $str);
  }

  /**
   * Provide configuration fields so user can specify allowed tags
   */
  public function getModuleConfigInputfields(array $data) {
    $inputfields = $this->wire(new InputfieldWrapper());
    $name = 'allowedTags';
    if (!isset($data[$name])) $data[$name] = $this->data[$name] ?? '';

    $f = $this->wire()->modules->get('InputfieldText');
    $f->attr('name', $name);
    $f->attr('value', $data[$name]);
    $f->label = 'Allowed HTML Tags';
    $f->description = "Enter the tags that should be allowed (e.g. `<p><strong><em>`).\n" .
      "All other tags will be stripped. Inline style and class attributes are always removed.";
    $inputfields->append($f);
    return $inputfields;
  }

  /**
   * magic get so we can access $this->allowedTags
   */
  public function __get($key) {
    return isset($this->data[$key]) ? $this->data[$key] : null;
  }

  /**
   * magic set to update config data
   */
  public function __set($key, $value) {
    $this->data[$key] = $value;
  }
}
