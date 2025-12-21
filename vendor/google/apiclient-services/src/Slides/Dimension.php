<?php


namespace Google\Service\Slides;

class Dimension extends \Google\Model
{
  
  public const UNIT_UNIT_UNSPECIFIED = 'UNIT_UNSPECIFIED';
  
  public const UNIT_EMU = 'EMU';
  
  public const UNIT_PT = 'PT';
  
  public $magnitude;
  
  public $unit;

  public function setMagnitude($magnitude)
  {
    $this->magnitude = $magnitude;
  }
  public function getMagnitude()
  {
    return $this->magnitude;
  }
  
  public function setUnit($unit)
  {
    $this->unit = $unit;
  }
  
  public function getUnit()
  {
    return $this->unit;
  }
}


class_alias(Dimension::class, 'Google_Service_Slides_Dimension');
