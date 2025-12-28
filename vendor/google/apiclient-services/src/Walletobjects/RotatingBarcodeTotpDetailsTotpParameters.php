<?php


namespace Google\Service\Walletobjects;

class RotatingBarcodeTotpDetailsTotpParameters extends \Google\Model
{
  
  public $key;
  
  public $valueLength;

  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setValueLength($valueLength)
  {
    $this->valueLength = $valueLength;
  }
  
  public function getValueLength()
  {
    return $this->valueLength;
  }
}


class_alias(RotatingBarcodeTotpDetailsTotpParameters::class, 'Google_Service_Walletobjects_RotatingBarcodeTotpDetailsTotpParameters');
