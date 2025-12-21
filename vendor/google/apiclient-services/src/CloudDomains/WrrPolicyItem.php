<?php


namespace Google\Service\CloudDomains;

class WrrPolicyItem extends \Google\Collection
{
  protected $collection_key = 'signatureRrdata';
  protected $healthCheckedTargetsType = HealthCheckTargets::class;
  protected $healthCheckedTargetsDataType = '';
  
  public $rrdata;
  
  public $signatureRrdata;
  
  public $weight;

  
  public function setHealthCheckedTargets(HealthCheckTargets $healthCheckedTargets)
  {
    $this->healthCheckedTargets = $healthCheckedTargets;
  }
  
  public function getHealthCheckedTargets()
  {
    return $this->healthCheckedTargets;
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
  public function setWeight($weight)
  {
    $this->weight = $weight;
  }
  public function getWeight()
  {
    return $this->weight;
  }
}


class_alias(WrrPolicyItem::class, 'Google_Service_CloudDomains_WrrPolicyItem');
