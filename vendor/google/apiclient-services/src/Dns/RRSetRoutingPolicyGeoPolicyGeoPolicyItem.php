<?php


namespace Google\Service\Dns;

class RRSetRoutingPolicyGeoPolicyGeoPolicyItem extends \Google\Collection
{
  protected $collection_key = 'signatureRrdatas';
  protected $healthCheckedTargetsType = RRSetRoutingPolicyHealthCheckTargets::class;
  protected $healthCheckedTargetsDataType = '';
  
  public $kind;
  
  public $location;
  
  public $rrdatas;
  
  public $signatureRrdatas;

  
  public function setHealthCheckedTargets(RRSetRoutingPolicyHealthCheckTargets $healthCheckedTargets)
  {
    $this->healthCheckedTargets = $healthCheckedTargets;
  }
  
  public function getHealthCheckedTargets()
  {
    return $this->healthCheckedTargets;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setRrdatas($rrdatas)
  {
    $this->rrdatas = $rrdatas;
  }
  
  public function getRrdatas()
  {
    return $this->rrdatas;
  }
  
  public function setSignatureRrdatas($signatureRrdatas)
  {
    $this->signatureRrdatas = $signatureRrdatas;
  }
  
  public function getSignatureRrdatas()
  {
    return $this->signatureRrdatas;
  }
}


class_alias(RRSetRoutingPolicyGeoPolicyGeoPolicyItem::class, 'Google_Service_Dns_RRSetRoutingPolicyGeoPolicyGeoPolicyItem');
