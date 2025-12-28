<?php


namespace Google\Service\Networkconnectivity;

class RemoteTransportProfile extends \Google\Collection
{
  protected $collection_key = 'supportedBandwidths';
  
  public $createTime;
  
  public $description;
  
  public $flow;
  
  public $labels;
  
  public $name;
  
  public $orderState;
  
  public $provider;
  
  public $providerSite;
  
  public $region;
  
  public $sla;
  
  public $supportedBandwidths;
  
  public $updateTime;

  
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
  
  public function setFlow($flow)
  {
    $this->flow = $flow;
  }
  
  public function getFlow()
  {
    return $this->flow;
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
  
  public function setOrderState($orderState)
  {
    $this->orderState = $orderState;
  }
  
  public function getOrderState()
  {
    return $this->orderState;
  }
  
  public function setProvider($provider)
  {
    $this->provider = $provider;
  }
  
  public function getProvider()
  {
    return $this->provider;
  }
  
  public function setProviderSite($providerSite)
  {
    $this->providerSite = $providerSite;
  }
  
  public function getProviderSite()
  {
    return $this->providerSite;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setSla($sla)
  {
    $this->sla = $sla;
  }
  
  public function getSla()
  {
    return $this->sla;
  }
  
  public function setSupportedBandwidths($supportedBandwidths)
  {
    $this->supportedBandwidths = $supportedBandwidths;
  }
  
  public function getSupportedBandwidths()
  {
    return $this->supportedBandwidths;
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


class_alias(RemoteTransportProfile::class, 'Google_Service_Networkconnectivity_RemoteTransportProfile');
