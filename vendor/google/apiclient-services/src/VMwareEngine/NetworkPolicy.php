<?php


namespace Google\Service\VMwareEngine;

class NetworkPolicy extends \Google\Model
{
  
  public $createTime;
  
  public $description;
  
  public $edgeServicesCidr;
  protected $externalIpType = NetworkService::class;
  protected $externalIpDataType = '';
  protected $internetAccessType = NetworkService::class;
  protected $internetAccessDataType = '';
  
  public $name;
  
  public $uid;
  
  public $updateTime;
  
  public $vmwareEngineNetwork;
  
  public $vmwareEngineNetworkCanonical;

  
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
  
  public function setEdgeServicesCidr($edgeServicesCidr)
  {
    $this->edgeServicesCidr = $edgeServicesCidr;
  }
  
  public function getEdgeServicesCidr()
  {
    return $this->edgeServicesCidr;
  }
  
  public function setExternalIp(NetworkService $externalIp)
  {
    $this->externalIp = $externalIp;
  }
  
  public function getExternalIp()
  {
    return $this->externalIp;
  }
  
  public function setInternetAccess(NetworkService $internetAccess)
  {
    $this->internetAccess = $internetAccess;
  }
  
  public function getInternetAccess()
  {
    return $this->internetAccess;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVmwareEngineNetwork($vmwareEngineNetwork)
  {
    $this->vmwareEngineNetwork = $vmwareEngineNetwork;
  }
  
  public function getVmwareEngineNetwork()
  {
    return $this->vmwareEngineNetwork;
  }
  
  public function setVmwareEngineNetworkCanonical($vmwareEngineNetworkCanonical)
  {
    $this->vmwareEngineNetworkCanonical = $vmwareEngineNetworkCanonical;
  }
  
  public function getVmwareEngineNetworkCanonical()
  {
    return $this->vmwareEngineNetworkCanonical;
  }
}


class_alias(NetworkPolicy::class, 'Google_Service_VMwareEngine_NetworkPolicy');
