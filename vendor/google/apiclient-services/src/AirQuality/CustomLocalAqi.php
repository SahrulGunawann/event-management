<?php


namespace Google\Service\AirQuality;

class CustomLocalAqi extends \Google\Model
{
  
  public $aqi;
  
  public $regionCode;

  
  public function setAqi($aqi)
  {
    $this->aqi = $aqi;
  }
  
  public function getAqi()
  {
    return $this->aqi;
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


class_alias(CustomLocalAqi::class, 'Google_Service_AirQuality_CustomLocalAqi');
