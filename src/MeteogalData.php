<?php
namespace Gonzaloerasoo\MeteogaliciaApiv5;

class MeteogalData
{
	private $precipitationAmount;

	function __construct($amount)
	{
		$this->precipitationAmount = $amount;
	}

	function getPrecipitationAmount()
	{
		return $this->precipitationAmount;
	}

	function __toString()
	{
		return "[MeteogalData: precipitationAmount = {$this->precipitationAmount}]";
	}
}

$obj = new MeteogalData(4);
echo $obj->getPrecipitationAmount() . "\n";
echo $obj;