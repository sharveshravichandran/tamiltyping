<?php
if ( ! function_exists('validateShipmentNo'))
{
	function validateShipmentNo($input, $orderid)
	{
		if(Orderstyle::count(array("conditions"=>"orderid = " . $orderid . " and shipmentno = '" . $input . "'")) == 0) 
			return TRUE;
		else
			return FALSE;
	}
}
?>
