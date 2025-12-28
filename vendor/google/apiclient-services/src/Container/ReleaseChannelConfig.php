<?php


namespace Google\Service\Container;

class ReleaseChannelConfig extends \Google\Collection
{
  
  public const CHANNEL_UNSPECIFIED = 'UNSPECIFIED';
  
  public const CHANNEL_RAPID = 'RAPID';
  
  public const CHANNEL_REGULAR = 'REGULAR';
  
  public const CHANNEL_STABLE = 'STABLE';
  
  public const CHANNEL_EXTENDED = 'EXTENDED';
  protected $collection_key = 'validVersions';
  
  public $channel;
  
  public $defaultVersion;
  
  public $upgradeTargetVersion;
  
  public $validVersions;

  
  public function setChannel($channel)
  {
    $this->channel = $channel;
  }
  
  public function getChannel()
  {
    return $this->channel;
  }
  
  public function setDefaultVersion($defaultVersion)
  {
    $this->defaultVersion = $defaultVersion;
  }
  
  public function getDefaultVersion()
  {
    return $this->defaultVersion;
  }
  
  public function setUpgradeTargetVersion($upgradeTargetVersion)
  {
    $this->upgradeTargetVersion = $upgradeTargetVersion;
  }
  
  public function getUpgradeTargetVersion()
  {
    return $this->upgradeTargetVersion;
  }
  
  public function setValidVersions($validVersions)
  {
    $this->validVersions = $validVersions;
  }
  
  public function getValidVersions()
  {
    return $this->validVersions;
  }
}


class_alias(ReleaseChannelConfig::class, 'Google_Service_Container_ReleaseChannelConfig');
