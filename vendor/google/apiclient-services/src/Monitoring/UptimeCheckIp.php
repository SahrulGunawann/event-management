<?php


namespace Google\Service\Monitoring;

class UptimeCheckIp extends \Google\Model
{
  
  public const REGION_REGION_UNSPECIFIED = 'REGION_UNSPECIFIED';
  
  public const REGION_USA = 'USA';
  
  public const REGION_EUROPE = 'EUROPE';
  
  public const REGION_SOUTH_AMERICA = 'SOUTH_AMERICA';
  
  public const REGION_ASIA_PACIFIC = 'ASIA_PACIFIC';
  
  public const REGION_USA_OREGON = 'USA_OREGON';
  
  public const REGION_USA_IOWA = 'USA_IOWA';
  
  public const REGION_USA_VIRGINIA = 'USA_VIRGINIA';
  
  public $ipAddress;
  
  public $location;
  
  public $region;

  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
}


class_alias(UptimeCheckIp::class, 'Google_Service_Monitoring_UptimeCheckIp');
