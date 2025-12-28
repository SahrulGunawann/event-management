<?php


namespace Google\Service\CloudDomains;

class GeoPolicyItem extends \Google\Collection
{
  protected $collection_key = 'signatureRrdata';
  protected $healthCheckedTargetsType = HealthCheckTargets::class;
  protected $healthCheckedTargetsDataType = '';
  
  public $location;
  
  public $rrdata;
  
  public $signatureRrdata;

  
  public function setHealthCheckedTargets(HealthCheckTargets $healthCheckedTargets)
  {
    $this->healthCheckedTargets = $healthCheckedTargets;
  }
  
  public function getHealthCheckedTargets()
  {
    return $this->healthCheckedTargets;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setRrdata($rrdata)
  {
    $this->rrdata = $rrdata;
  }
  
  public function getRrdata()
  {
    return $this->rrdata;
  }
  
  public function setSignatureRrdata($signatureRrdata)
  {
    $this->signatureRrdata = $signatureRrdata;
  }
  
  public function getSignatureRrdata()
  {
    return $this->signatureRrdata;
  }
}


class_alias(GeoPolicyItem::class, 'Google_Service_CloudDomains_GeoPolicyItem');
