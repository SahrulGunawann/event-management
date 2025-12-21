<?php


namespace Google\Service\SecurityCommandCenter;

class Geolocation extends \Google\Model
{
  
  public $regionCode;

  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
}


class_alias(Geolocation::class, 'Google_Service_SecurityCommandCenter_Geolocation');
