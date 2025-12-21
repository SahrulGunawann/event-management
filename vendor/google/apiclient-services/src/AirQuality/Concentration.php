<?php


namespace Google\Service\AirQuality;

class Concentration extends \Google\Model
{
  
  public const UNITS_UNIT_UNSPECIFIED = 'UNIT_UNSPECIFIED';
  
  public const UNITS_PARTS_PER_BILLION = 'PARTS_PER_BILLION';
  
  public const UNITS_MICROGRAMS_PER_CUBIC_METER = 'MICROGRAMS_PER_CUBIC_METER';
  
  public $units;
  
  public $value;

  
  public function setUnits($units)
  {
    $this->units = $units;
  }
  
  public function getUnits()
  {
    return $this->units;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(Concentration::class, 'Google_Service_AirQuality_Concentration');
