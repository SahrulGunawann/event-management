<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2Geolocation extends \Google\Model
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


class_alias(GoogleCloudSecuritycenterV2Geolocation::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2Geolocation');
