<?php
/**
 * Class Form - membangun form HTML secara dinamis.
 * Tipe: text, textarea, select, radio, checkbox, password, number, date, file, hidden.
 * Semua nilai yang dicetak di-escape (htmlspecialchars).
 */
class Form
{
    private $fields    = [];
    private $action;
    private $submit;
    private $cancelUrl;
    private $values    = [];
    private $errors    = [];
    private $hasFile   = false;

    private const ALLOWED_TYPES = [
        "text", "textarea", "select", "radio", "checkbox",
        "password", "number", "date", "file", "hidden"
    ];
    private const ALLOWED_ATTR = [
        "required", "placeholder", "min", "max", "step",
        "accept", "rows", "maxlength"
    ];

    public function __construct($action = "", $submit = "Submit Form", $cancelUrl = null)
    {
        $this->action    = $action;
        $this->submit    = $submit;
        $this->cancelUrl = $cancelUrl;
    }

    /**
     * @param string $name    atribut name
     * @param string $label   teks label
     * @param string $type    salah satu ALLOWED_TYPES
     * @param array  $options pasangan value => label (select/radio/checkbox)
     * @param array  $attr    required, placeholder, min, step, accept, value (nilai default), dst.
     */
    public function addField($name, $label, $type = "text", $options = [], $attr = [])
    {
        if (!in_array($type, self::ALLOWED_TYPES, true)) $type = "text";
        if ($type === "file") $this->hasFile = true;
        $this->fields[] = [
            "name" => $name, "label" => $label,
            "type" => $type, "options" => $options, "attr" => $attr
        ];
    }

    /** Isi ulang form (mis. data lama saat ubah / data POST saat validasi gagal). */
    public function setValues(array $values) { $this->values = $values; }

    /** Pesan kesalahan per field: ['nama' => 'Nama wajib diisi']. */
    public function setErrors(array $errors) { $this->errors = $errors; }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    private function attrs(array $attr, $type)
    {
        $out = "";
        foreach (self::ALLOWED_ATTR as $k) {
            if (!isset($attr[$k])) continue;
            if ($k === "required") {
                if ($attr[$k] && $type !== "checkbox") $out .= " required";
                continue;
            }
            $out .= " " . $k . '="' . $this->e($attr[$k]) . '"';
        }
        return $out;
    }

    private function current($field)
    {
        $n = $field["name"];
        if (array_key_exists($n, $this->values)) return $this->values[$n];
        if (isset($field["attr"]["value"]))      return $field["attr"]["value"];
        return $field["type"] === "checkbox" ? [] : "";
    }

    public function displayForm()
    {
        $enc = $this->hasFile ? ' enctype="multipart/form-data"' : "";
        echo '<form action="' . $this->e($this->action) . '" method="POST"' . $enc . '>';

        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $type = $field["type"];
            $cur  = $this->current($field);
            $req  = $this->attrs($field["attr"], $type);

            if ($type === "hidden") {
                echo '<input type="hidden" name="' . $name . '" value="' . $this->e($cur) . '">';
                continue;
            }

            echo '<div class="input"><label>' . $this->e($field["label"]);
            if (!empty($field["attr"]["required"])) echo ' <span class="req">*</span>';
            echo '</label>';

            switch ($type) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"' . $req . '>'
                       . $this->e($cur) . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"' . $req . '>';
                    foreach ($field["options"] as $v => $label) {
                        $sel = ((string)$v === (string)$cur) ? ' selected' : '';
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>'
                           . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    echo '<div class="choice">';
                    foreach ($field["options"] as $v => $label) {
                        $chk = ((string)$v === (string)$cur) ? ' checked' : '';
                        echo '<label><input type="radio" name="' . $name . '" value="'
                           . $this->e($v) . '"' . $chk . $req . '> ' . $this->e($label) . '</label> ';
                    }
                    echo '</div>';
                    break;

                case "checkbox":
                    $cur = is_array($cur) ? $cur : [$cur];
                    echo '<div class="choice">';
                    foreach ($field["options"] as $v => $label) {
                        $chk = in_array((string)$v, array_map('strval', $cur), true) ? ' checked' : '';
                        echo '<label><input type="checkbox" name="' . $name . '[]" value="'
                           . $this->e($v) . '"' . $chk . '> ' . $this->e($label) . '</label> ';
                    }
                    echo '</div>';
                    break;

                case "password":
                    // password tidak pernah diisi ulang
                    echo '<input type="password" name="' . $name . '"' . $req . '>';
                    break;

                case "file":
                    echo '<input type="file" name="' . $name . '"' . $req . '>';
                    break;

                default: // text, number, date
                    echo '<input type="' . $type . '" name="' . $name . '" value="'
                       . $this->e($cur) . '"' . $req . '>';
            }

            if (isset($this->errors[$field["name"]])) {
                echo '<small class="error">' . $this->e($this->errors[$field["name"]]) . '</small>';
            }
            echo '</div>';
        }

        echo '<div class="submit"><button type="submit" name="submit" value="1">'
           . $this->e($this->submit) . '</button>';
        if ($this->cancelUrl) {
            echo ' <a class="btn-link" href="' . $this->e($this->cancelUrl) . '">Batal</a>';
        }
        echo '</div></form>';
    }
}
?>
