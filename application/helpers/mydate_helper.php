<?php 
if(! function_exists("mysql_to_human"))
{
	function mysql_to_human($datevalue)
	{
		list($datetime, $tz) = explode("+", $datevalue);

		if( stripos($datevalue, "T"))
			list($date, $time) = explode('T', $datetime);
		else
			list($date, $time) = explode(' ', $datetime);

		list($year, $month, $day) = explode('-', $date);
		
		list($hour, $minute, $second) = explode(':', $time);

		$time = mktime($hour, $minute, $second, $month, $day, $year);

		$time = gmt_to_local($time, MY_TIMEZONE);

		$r = date('d', $time) . '-' . date('m', $time) . '-' . date('Y', $time) . ' ';

		$r .= date('h', $time) . ':' . date('i', $time);

		$r .= ':' . date('s', $time);

		$r .= ' ' . date('A', $time);

		return $r;
	}
}

if (!function_exists("g3_date_format")) 
{
	function g3_date_format($datevalue)
	{
		if (stripos($datevalue, "+"))
			list($datetime, $tz) = explode("+", $datevalue);
		else
			$datetime = $datevalue;

		$time = FALSE;
		if (stripos($datevalue, "T"))
			list($date, $time) = explode('T', $datetime);
		elseif(strlen($datevalue) > 10)
		{
			list($date, $time) = explode(' ', $datetime);
		}
		else
			$date = $datevalue;

		list($year, $month, $day) = explode('-', $date);
		
		if($time)
		{
			list($hour, $minute, $second) = explode(':', $time);
			$time = mktime($hour, $minute, $second, $month, $day, $year);
		}
		else
			$time = mktime(null, null, null, $month, $day, $year);

		$time = gmt_to_local($time, MY_TIMEZONE);

		if (date('Y', $time) == date('Y', now()))
			$r = date('M', $time) . '-' . date('d', $time);
		else
			$r = date('d', $time) . '-' . date('m', $time) . '-' . date('Y', $time) . ' ';

		return $r;
	}
}

if(!function_exists("time_to_human"))
{
	function time_to_human()
	{
		$time = now();

		$time = gmt_to_local($time, "UP55");

		$r = date('d', $time) . '-' . date('m', $time) . '-' . date('Y', $time) . ' ';

		$r .= date('h', $time) . ':' . date('i', $time);

		$r .= ':' . date('s', $time);

		$r .= ' ' . date('A', $time);

		return $r;
	}
}
?>