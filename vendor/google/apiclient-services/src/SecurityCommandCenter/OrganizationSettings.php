<?php


namespace Google\Service\SecurityCommandCenter;

class OrganizationSettings extends \Google\Model
{
  protected $assetDiscoveryConfigType = AssetDiscoveryConfig::class;
  protected $assetDiscoveryConfigDataType = '';
  
  public $enableAssetDiscovery;
  
  public $name;

  
  public function setAssetDiscoveryConfig(AssetDiscoveryConfig $assetDiscoveryConfig)
  {
    $this->assetDiscoveryConfig = $assetDiscoveryConfig;
  }
  
  public function getAssetDiscoveryConfig()
  {
    return $this->assetDiscoveryConfig;
  }
  
  public function setEnableAssetDiscovery($enableAssetDiscovery)
  {
    $this->enableAssetDiscovery = $enableAssetDiscovery;
  }
  
  public function getEnableAssetDiscovery()
  {
    return $this->enableAssetDiscovery;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(OrganizationSettings::class, 'Google_Service_SecurityCommandCenter_OrganizationSettings');
