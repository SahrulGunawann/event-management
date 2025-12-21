<?php


namespace Google\Service\Dns;

class ResponsePolicy extends \Google\Collection
{
  protected $collection_key = 'networks';
  
  public $description;
  protected $gkeClustersType = ResponsePolicyGKECluster::class;
  protected $gkeClustersDataType = 'array';
  
  public $id;
  
  public $kind;
  
  public $labels;
  protected $networksType = ResponsePolicyNetwork::class;
  protected $networksDataType = 'array';
  
  public $responsePolicyName;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setGkeClusters($gkeClusters)
  {
    $this->gkeClusters = $gkeClusters;
  }
  
  public function getGkeClusters()
  {
    return $this->gkeClusters;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setNetworks($networks)
  {
    $this->networks = $networks;
  }
  
  public function getNetworks()
  {
    return $this->networks;
  }
  
  public function setResponsePolicyName($responsePolicyName)
  {
    $this->responsePolicyName = $responsePolicyName;
  }
  
  public function getResponsePolicyName()
  {
    return $this->responsePolicyName;
  }
}


class_alias(ResponsePolicy::class, 'Google_Service_Dns_ResponsePolicy');
