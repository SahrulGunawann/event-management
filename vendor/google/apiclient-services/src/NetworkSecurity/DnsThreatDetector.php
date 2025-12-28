<?php


namespace Google\Service\NetworkSecurity;

class DnsThreatDetector extends \Google\Collection
{
  
  public const PROVIDER_PROVIDER_UNSPECIFIED = 'PROVIDER_UNSPECIFIED';
  
  public const PROVIDER_INFOBLOX = 'INFOBLOX';
  protected $collection_key = 'excludedNetworks';
  
  public $createTime;
  
  public $excludedNetworks;
  
  public $labels;
  
  public $name;
  
  public $provider;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setExcludedNetworks($excludedNetworks)
  {
    $this->excludedNetworks = $excludedNetworks;
  }
  
  public function getExcludedNetworks()
  {
    return $this->excludedNetworks;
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
  
  public function setProvider($provider)
  {
    $this->provider = $provider;
  }
  
  public function getProvider()
  {
    return $this->provider;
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


class_alias(DnsThreatDetector::class, 'Google_Service_NetworkSecurity_DnsThreatDetector');
