<?php


namespace Google\Service\Networkconnectivity;

class Transport extends \Google\Collection
{
  protected $collection_key = 'advertisedRoutes';
  
  public $adminEnabled;
  
  public $advertisedRoutes;
  
  public $bandwidth;
  
  public $createTime;
  
  public $description;
  
  public $generatedActivationKey;
  
  public $labels;
  
  public $mtuLimit;
  
  public $name;
  
  public $network;
  
  public $providedActivationKey;
  
  public $region;
  
  public $remoteProfile;
  
  public $stackType;
  
  public $state;
  
  public $updateTime;

  
  public function setAdminEnabled($adminEnabled)
  {
    $this->adminEnabled = $adminEnabled;
  }
  
  public function getAdminEnabled()
  {
    return $this->adminEnabled;
  }
  
  public function setAdvertisedRoutes($advertisedRoutes)
  {
    $this->advertisedRoutes = $advertisedRoutes;
  }
  
  public function getAdvertisedRoutes()
  {
    return $this->advertisedRoutes;
  }
  
  public function setBandwidth($bandwidth)
  {
    $this->bandwidth = $bandwidth;
  }
  
  public function getBandwidth()
  {
    return $this->bandwidth;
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
  
  public function setGeneratedActivationKey($generatedActivationKey)
  {
    $this->generatedActivationKey = $generatedActivationKey;
  }
  
  public function getGeneratedActivationKey()
  {
    return $this->generatedActivationKey;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMtuLimit($mtuLimit)
  {
    $this->mtuLimit = $mtuLimit;
  }
  
  public function getMtuLimit()
  {
    return $this->mtuLimit;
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
  
  public function setProvidedActivationKey($providedActivationKey)
  {
    $this->providedActivationKey = $providedActivationKey;
  }
  
  public function getProvidedActivationKey()
  {
    return $this->providedActivationKey;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setRemoteProfile($remoteProfile)
  {
    $this->remoteProfile = $remoteProfile;
  }
  
  public function getRemoteProfile()
  {
    return $this->remoteProfile;
  }
  
  public function setStackType($stackType)
  {
    $this->stackType = $stackType;
  }
  
  public function getStackType()
  {
    return $this->stackType;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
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


class_alias(Transport::class, 'Google_Service_Networkconnectivity_Transport');
