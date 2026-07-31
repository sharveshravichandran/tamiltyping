<?php
if ( ! function_exists('script_tag'))
{
	function script_tag($src = '', $type = 'text/javascript', $charset = 'utf-8', $index_page = FALSE)
	{
		$CI =& get_instance();

		$link = '<script ';

		if (is_array($src))
		{
			foreach ($src as $k=>$v)
			{
				if ($k == 'src' AND strpos($v, '://') === FALSE)
				{
					if ($index_page === TRUE)
					{
						$link .= 'src="'.$CI->config->site_url($v).'" ';
					}
					else
					{
						$link .= 'src="'.$CI->config->slash_item('base_url').$v.'" ';
					}
				}
				else
				{
					$link .= "$k=\"$v\" ";
				}
			}

			$link .= "/>";
		}
		else
		{
			if (strpos($src, '://') !== FALSE)
			{
				$link .= 'src="'.$src.'" ';
			}
			elseif ($index_page === TRUE)
			{
				$link .= 'src="'.$CI->config->site_url($src).'" ';
			}
			else
			{
				$link .= 'src="'.$CI->config->slash_item('base_url').$src.'" ';
			}

			$link .= ' type="'.$type.'" ';

			$link .= '></script>';
		}


		return $link . PHP_EOL;
	}
}
?>
