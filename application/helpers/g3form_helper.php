<?php 
    if ( ! function_exists('form_textarea'))
    {
        /**
         * Textarea field
         *
         * @param	mixed	$data
         * @param	string	$value
         * @param	mixed	$extra
         * @return	string
         */
        function form_textarea($data = '', $value = '', $extra = '', $escape=TRUE)
        {
            $defaults = array(
                'name' => is_array($data) ? '' : $data,
                'cols' => '40',
                'rows' => '10'
            );

            if ( ! is_array($data) OR ! isset($data['value']))
            {
                $val = $value;
            }
            else
            {
                $val = $data['value'];
                unset($data['value']); // textareas don't use the value attribute
            }

            return '<textarea '._parse_form_attributes($data, $defaults)._attributes_to_string($extra).'>'
                . ($escape ? html_escape($val) : $val)
                ."</textarea>\n";
        }
    }

if ( ! function_exists('suffix_input'))
{
	/**
	 * Text Input Field
	 *
	 * @param	mixed
	 * @param	string
	 * @param	mixed
	 * @return	string
	 */
	function suffix_input($data = '', $value = '', $extra = '', $suffix = 'suffix')
	{
        $result = "";
		$defaults = array(
			'type' => 'text',
			'name' => is_array($data) ? '' : $data,
			'value' => $value
		);
        $result = "<div class='suffixbox'>";
        $result .= '<input '._parse_form_attributes($data, $defaults)._attributes_to_string($extra)." />";
        $result .= "<span>" . $suffix . "</span>\n";
        $result .= "</div>";
        return $result;
	}
}

// ------------------------------------------------------------------------

if ( ! function_exists('form_hidden'))
{
	/**
	 * Hidden Input Field
	 *
	 * Generates hidden fields. You can pass a simple key/value string or
	 * an associative array with multiple values.
	 *
	 * @param	mixed	$name		Field name
	 * @param	string	$value		Field value
	 * @param	bool	$recursing
	 * @return	string
	 */
	function form_hidden($name, $value = '', $recursing = FALSE, $extra = '')
	{
		static $form;

		if ($recursing === FALSE)
		{
			$form = "\n";
		}

		if (is_array($name))
		{
			foreach ($name as $key => $val)
			{
				form_hidden($key, $val, TRUE, $extra);
			}

			return $form;
		}

		if ( ! is_array($value))
		{
			$form .= '<input type="hidden" name="'.$name.'" value="'.html_escape($value). "\" " 
			. $extra . " />\n";
		}
		else
		{
			foreach ($value as $k => $v)
			{
				$k = is_int($k) ? '' : $k;
				form_hidden($name.'['.$k.']', $v, TRUE, $extra);
			}
		}

		return $form;
	}
}

// ------------------------------------------------------------------------