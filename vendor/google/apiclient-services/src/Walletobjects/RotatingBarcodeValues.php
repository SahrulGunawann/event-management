<?php


namespace Google\Service\Walletobjects;

class RotatingBarcodeValues extends \Google\Collection
{
  protected $collection_key = 'values';
  
  public $periodMillis;
  
  public $startDateTime;
  
  public $values;

  
  public function setPeriodMillis($periodMillis)
  {
    $this->periodMillis = $periodMillis;
  }
  
  public function getPeriodMillis()
  {
    return $this->periodMillis;
  }
  
  public function setStartDateTime($startDateTime)
  {
    $this->startDateTime = $startDateTime;
  }
  
  public function getStartDateTime()
  {
    return $this->startDateTime;
  }
  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(RotatingBarcodeValues::class, 'Google_Service_Walletobjects_RotatingBarcodeValues');
