<?php


namespace Google\Service\ManufacturerCenter;

class FloatUnit extends \Google\Model
{
  
  public $amount;
  
  public $unit;

  public function setAmount($amount)
  {
    $this->amount = $amount;
  }
  public function getAmount()
  {
    return $this->amount;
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


class_alias(FloatUnit::class, 'Google_Service_ManufacturerCenter_FloatUnit');
