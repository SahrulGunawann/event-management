<?php


namespace Google\Service\CloudDomains;

class RRSetRoutingPolicy extends \Google\Model
{
  protected $geoType = GeoPolicy::class;
  protected $geoDataType = '';
  protected $geoPolicyType = GeoPolicy::class;
  protected $geoPolicyDataType = '';
  
  public $healthCheck;
  protected $primaryBackupType = PrimaryBackupPolicy::class;
  protected $primaryBackupDataType = '';
  protected $wrrType = WrrPolicy::class;
  protected $wrrDataType = '';
  protected $wrrPolicyType = WrrPolicy::class;
  protected $wrrPolicyDataType = '';

  
  public function setGeo(GeoPolicy $geo)
  {
    $this->geo = $geo;
  }
  
  public function getGeo()
  {
    return $this->geo;
  }
  
  public function setGeoPolicy(GeoPolicy $geoPolicy)
  {
    $this->geoPolicy = $geoPolicy;
  }
  
  public function getGeoPolicy()
  {
    return $this->geoPolicy;
  }
  
  public function setHealthCheck($healthCheck)
  {
    $this->healthCheck = $healthCheck;
  }
  
  public function getHealthCheck()
  {
    return $this->healthCheck;
  }
  
  public function setPrimaryBackup(PrimaryBackupPolicy $primaryBackup)
  {
    $this->primaryBackup = $primaryBackup;
  }
  
  public function getPrimaryBackup()
  {
    return $this->primaryBackup;
  }
  
  public function setWrr(WrrPolicy $wrr)
  {
    $this->wrr = $wrr;
  }
  
  public function getWrr()
  {
    return $this->wrr;
  }
  
  public function setWrrPolicy(WrrPolicy $wrrPolicy)
  {
    $this->wrrPolicy = $wrrPolicy;
  }
  
  public function getWrrPolicy()
  {
    return $this->wrrPolicy;
  }
}


class_alias(RRSetRoutingPolicy::class, 'Google_Service_CloudDomains_RRSetRoutingPolicy');
