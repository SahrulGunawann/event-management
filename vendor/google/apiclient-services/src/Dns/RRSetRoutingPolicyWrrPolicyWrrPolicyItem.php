<?php


namespace Google\Service\Dns;

class RRSetRoutingPolicyWrrPolicyWrrPolicyItem extends \Google\Collection
{
  protected $collection_key = 'signatureRrdatas';
  protected $healthCheckedTargetsType = RRSetRoutingPolicyHealthCheckTargets::class;
  protected $healthCheckedTargetsDataType = '';
  
  public $kind;
  
  public $rrdatas;
  
  public $signatureRrdatas;
  
  public $weight;

  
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
  public function setWeight($weight)
  {
    $this->weight = $weight;
  }
  public function getWeight()
  {
    return $this->weight;
  }
}


class_alias(RRSetRoutingPolicyWrrPolicyWrrPolicyItem::class, 'Google_Service_Dns_RRSetRoutingPolicyWrrPolicyWrrPolicyItem');
