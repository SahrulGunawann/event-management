<?php


namespace Google\Service\ShoppingContent;

class DeliveryAreaPostalCodeRange extends \Google\Model
{
  
  public $firstPostalCode;
  
  public $lastPostalCode;

  
  public function setFirstPostalCode($firstPostalCode)
  {
    $this->firstPostalCode = $firstPostalCode;
  }
  
  public function getFirstPostalCode()
  {
    return $this->firstPostalCode;
  }
  
  public function setLastPostalCode($lastPostalCode)
  {
    $this->lastPostalCode = $lastPostalCode;
  }
  
  public function getLastPostalCode()
  {
    return $this->lastPostalCode;
  }
}


class_alias(DeliveryAreaPostalCodeRange::class, 'Google_Service_ShoppingContent_DeliveryAreaPostalCodeRange');
