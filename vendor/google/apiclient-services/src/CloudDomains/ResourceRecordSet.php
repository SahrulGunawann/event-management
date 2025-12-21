<?php


namespace Google\Service\CloudDomains;

class ResourceRecordSet extends \Google\Collection
{
  protected $collection_key = 'signatureRrdata';
  
  public $name;
  protected $routingPolicyType = RRSetRoutingPolicy::class;
  protected $routingPolicyDataType = '';
  
  public $rrdata;
  
  public $signatureRrdata;
  
  public $ttl;
  
  public $type;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRoutingPolicy(RRSetRoutingPolicy $routingPolicy)
  {
    $this->routingPolicy = $routingPolicy;
  }
  
  public function getRoutingPolicy()
  {
    return $this->routingPolicy;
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
  
  public function setTtl($ttl)
  {
    $this->ttl = $ttl;
  }
  
  public function getTtl()
  {
    return $this->ttl;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(ResourceRecordSet::class, 'Google_Service_CloudDomains_ResourceRecordSet');
