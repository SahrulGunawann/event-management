<?php


namespace Google\Service\AndroidPublisher;

class ExternalTransactionAddress extends \Google\Model
{
  
  public $administrativeArea;
  
  public $regionCode;

  
  public function setAdministrativeArea($administrativeArea)
  {
    $this->administrativeArea = $administrativeArea;
  }
  
  public function getAdministrativeArea()
  {
    return $this->administrativeArea;
  }
  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
}


class_alias(ExternalTransactionAddress::class, 'Google_Service_AndroidPublisher_ExternalTransactionAddress');
