<?php


namespace Google\Service\Dns;

class RRSetRoutingPolicy extends \Google\Model
{
  protected $geoType = RRSetRoutingPolicyGeoPolicy::class;
  protected $geoDataType = '';
  
  public $healthCheck;
  
  public $kind;
  protected $primaryBackupType = RRSetRoutingPolicyPrimaryBackupPolicy::class;
  protected $primaryBackupDataType = '';
  protected $wrrType = RRSetRoutingPolicyWrrPolicy::class;
  protected $wrrDataType = '';

  
  public function setGeo(RRSetRoutingPolicyGeoPolicy $geo)
  {
    $this->geo = $geo;
  }
  
  public function getGeo()
  {
    return $this->geo;
  }
  
  public function setHealthCheck($healthCheck)
  {
    $this->healthCheck = $healthCheck;
  }
  
  public function getHealthCheck()
  {
    return $this->healthCheck;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPrimaryBackup(RRSetRoutingPolicyPrimaryBackupPolicy $primaryBackup)
  {
    $this->primaryBackup = $primaryBackup;
  }
  
  public function getPrimaryBackup()
  {
    return $this->primaryBackup;
  }
  
  public function setWrr(RRSetRoutingPolicyWrrPolicy $wrr)
  {
    $this->wrr = $wrr;
  }
  
  public function getWrr()
  {
    return $this->wrr;
  }
}


class_alias(RRSetRoutingPolicy::class, 'Google_Service_Dns_RRSetRoutingPolicy');
