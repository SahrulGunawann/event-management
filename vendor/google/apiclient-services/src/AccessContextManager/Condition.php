<?php


namespace Google\Service\AccessContextManager;

class Condition extends \Google\Collection
{
  protected $collection_key = 'vpcNetworkSources';
  protected $devicePolicyType = DevicePolicy::class;
  protected $devicePolicyDataType = '';
  
  public $ipSubnetworks;
  
  public $members;
  
  public $negate;
  
  public $regions;
  
  public $requiredAccessLevels;
  protected $vpcNetworkSourcesType = VpcNetworkSource::class;
  protected $vpcNetworkSourcesDataType = 'array';

  
  public function setDevicePolicy(DevicePolicy $devicePolicy)
  {
    $this->devicePolicy = $devicePolicy;
  }
  
  public function getDevicePolicy()
  {
    return $this->devicePolicy;
  }
  
  public function setIpSubnetworks($ipSubnetworks)
  {
    $this->ipSubnetworks = $ipSubnetworks;
  }
  
  public function getIpSubnetworks()
  {
    return $this->ipSubnetworks;
  }
  
  public function setMembers($members)
  {
    $this->members = $members;
  }
  
  public function getMembers()
  {
    return $this->members;
  }
  
  public function setNegate($negate)
  {
    $this->negate = $negate;
  }
  
  public function getNegate()
  {
    return $this->negate;
  }
  
  public function setRegions($regions)
  {
    $this->regions = $regions;
  }
  
  public function getRegions()
  {
    return $this->regions;
  }
  
  public function setRequiredAccessLevels($requiredAccessLevels)
  {
    $this->requiredAccessLevels = $requiredAccessLevels;
  }
  
  public function getRequiredAccessLevels()
  {
    return $this->requiredAccessLevels;
  }
  
  public function setVpcNetworkSources($vpcNetworkSources)
  {
    $this->vpcNetworkSources = $vpcNetworkSources;
  }
  
  public function getVpcNetworkSources()
  {
    return $this->vpcNetworkSources;
  }
}


class_alias(Condition::class, 'Google_Service_AccessContextManager_Condition');
