
<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField(
        $name,
        $label,
        $type = "text",
        $options = [],
        $required = false
    ) {
        $allowed = [
            "text",
            "textarea",
            "select",
            "radio",
            "checkbox",
            "password",
            "date",
            "hidden",
            "file"
        ];

        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }

        $this->fields[] = [
            "name" => $name,
            "label" => $label,
            "type" => $type,
            "options" => $options,
            "required" => $required
        ];
    }

    private function e($value)
    {
        return htmlspecialchars(
            (string)$value,
            ENT_QUOTES,
            "UTF-8"
        );
    }

    public function displayForm()
    {
        // Memeriksa apakah form menggunakan input file
        $hasFile = false;

        foreach ($this->fields as $field) {
            if ($field["type"] === "file") {
                $hasFile = true;
                break;
            }
        }

        // Menambahkan enctype jika terdapat input file
        $enctype = $hasFile
            ? ' enctype="multipart/form-data"'
            : '';

        // Membuka form
        echo '<form action="' . $this->e($this->action)
            . '" method="POST"' . $enctype . '>';

        echo '<table>';

        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $label = $this->e($field["label"]);

            $required = !empty($field["required"])
                ? " required"
                : "";

            echo '<tr><td><label>' . $label
                . '</label></td><td>';

            switch ($field["type"]) {

                case "textarea":
                    echo '<textarea name="' . $name
                        . '" rows="4"' . $required
                        . '></textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name
                        . '"' . $required . '>';

                    foreach ($field["options"] as $v => $text) {
                        echo '<option value="' . $this->e($v) . '">'
                            . $this->e($text)
                            . '</option>';
                    }

                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $text) {
                        echo '<label><input type="radio" name="'
                            . $name . '" value="' . $this->e($v)
                            . '"' . $required . '> '
                            . $this->e($text)
                            . '</label> ';

                        $required = "";
                    }
                    break;

                case "checkbox":
                    foreach ($field["options"] as $v => $text) {
                        echo '<label><input type="checkbox" name="'
                            . $name . '[]" value="' . $this->e($v)
                            . '"> '
                            . $this->e($text)
                            . '</label> ';
                    }
                    break;

                case "password":
                    echo '<input type="password" name="'
                        . $name . '"' . $required . '>';
                    break;

                case "date":
                    echo '<input type="date" name="'
                        . $name . '"' . $required . '>';
                    break;

                case "hidden":
                    echo '<input type="hidden" name="' . $name
                        . '" value="'
                        . $this->e($field["options"]["value"] ?? "")
                        . '">';
                    break;

                case "file":
                    echo '<input type="file" name="'
                        . $name . '"' . $required . '>';
                    break;

                default:
                    echo '<input type="text" name="'
                        . $name . '"' . $required . '>';
            }

            echo '</td></tr>';
        }

        echo '<tr><td colspan="2">';
        echo '<button type="submit">'
            . $this->e($this->submit)
            . '</button>';
        echo '</td></tr>';

        echo '</table>';
        echo '</form>';
    }
}
?>
