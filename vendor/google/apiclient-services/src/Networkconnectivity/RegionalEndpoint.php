<?php


namespace Google\Service\Networkconnectivity;

class RegionalEndpoint extends \Google\Model
{
  
  public const ACCESS_TYPE_ACCESS_TYPE_UNSPECIFIED = 'ACCESS_TYPE_UNSPECIFIED';
  
  public const ACCESS_TYPE_GLOBAL = 'GLOBAL';
  
  public const ACCESS_TYPE_REGIONAL = 'REGIONAL';
  
  public $accessType;
  
  public $address;
  
  public $createTime;
  
  public $description;
  
  public $ipAddress;
  
  public $labels;
  
  public $name;
  
  public $network;
  
  public $pscForwardingRule;
  
  public $subnetwork;
  
  public $targetGoogleApi;
  
  public $updateTime;

  
  public function setAccessType($accessType)
  {
    $this->accessType = $accessType;
  }
  
  public function getAccessType()
  {
    return $this->accessType;
  }
  
  public function setAddress($address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setPscForwardingRule($pscForwardingRule)
  {
    $this->pscForwardingRule = $pscForwardingRule;
  }
  
  public function getPscForwardingRule()
  {
    return $this->pscForwardingRule;
  }
  
  public function setSubnetwork($subnetwork)
  {
    $this->subnetwork = $subnetwork;
  }
  
  public function getSubnetwork()
  {
    return $this->subnetwork;
  }
  
  public function setTargetGoogleApi($targetGoogleApi)
  {
    $this->targetGoogleApi = $targetGoogleApi;
  }
  
  public function getTargetGoogleApi()
  {
    return $this->targetGoogleApi;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(RegionalEndpoint::class, 'Google_Service_Networkconnectivity_RegionalEndpoint');
