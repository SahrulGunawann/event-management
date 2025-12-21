<?php


namespace Google\Service\DeveloperConnect;

class CryptoKeyConfig extends \Google\Model
{
  
  public $keyReference;

  
  public function setKeyReference($keyReference)
  {
    $this->keyReference = $keyReference;
  }
  
  public function getKeyReference()
  {
    return $this->keyReference;
  }
}


class_alias(CryptoKeyConfig::class, 'Google_Service_DeveloperConnect_CryptoKeyConfig');
