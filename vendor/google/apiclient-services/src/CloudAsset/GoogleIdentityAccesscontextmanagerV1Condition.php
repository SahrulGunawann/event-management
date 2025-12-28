<?php


namespace Google\Service\CloudAsset;

class GoogleIdentityAccesscontextmanagerV1Condition extends \Google\Collection
{
  protected $collection_key = 'vpcNetworkSources';
  protected $devicePolicyType = GoogleIdentityAccesscontextmanagerV1DevicePolicy::class;
  protected $devicePolicyDataType = '';
  
  public $ipSubnetworks;
  
  public $members;
  
  public $negate;
  
  public $regions;
  
  public $requiredAccessLevels;
  protected $vpcNetworkSourcesType = GoogleIdentityAccesscontextmanagerV1VpcNetworkSource::class;
  protected $vpcNetworkSourcesDataType = 'array';

  
  public function setDevicePolicy(GoogleIdentityAccesscontextmanagerV1DevicePolicy $devicePolicy)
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


class_alias(GoogleIdentityAccesscontextmanagerV1Condition::class, 'Google_Service_CloudAsset_GoogleIdentityAccesscontextmanagerV1Condition');
