<?php
if ( ! function_exists('sendNotification'))
{
	function sendNotification($refid, $data)
	{
		$result = FALSE;
		try 
		{
			$subscribers = User::find_all_by_refid_and_status($refid, "Y");
			if($subscribers)
			{
				foreach($subscribers as $subscriber)
				{
					Notification::notify($data, $subscriber->id);
				}
				$result = TRUE;
			}
		} catch (Exception $e) 
		{
			$result = FALSE;
		}
		return $result;
	}
}
?>
