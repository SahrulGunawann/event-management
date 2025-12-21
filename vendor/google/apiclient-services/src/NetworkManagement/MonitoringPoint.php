<?php


namespace Google\Service\NetworkManagement;

class MonitoringPoint extends \Google\Collection
{
  protected $collection_key = 'providerTags';
  
  public $autoGeoLocationEnabled;
  
  public $connectionStatus;
  
  public $createTime;
  
  public $displayName;
  
  public $errors;
  protected $geoLocationType = GeoLocation::class;
  protected $geoLocationDataType = '';
  protected $hostType = Host::class;
  protected $hostDataType = '';
  
  public $hostname;
  
  public $name;
  protected $networkInterfacesType = NetworkInterface::class;
  protected $networkInterfacesDataType = 'array';
  
  public $originatingIp;
  protected $providerTagsType = ProviderTag::class;
  protected $providerTagsDataType = 'array';
  
  public $type;
  
  public $updateTime;
  
  public $upgradeAvailable;
  
  public $upgradeType;
  
  public $version;

  
  public function setAutoGeoLocationEnabled($autoGeoLocationEnabled)
  {
    $this->autoGeoLocationEnabled = $autoGeoLocationEnabled;
  }
  
  public function getAutoGeoLocationEnabled()
  {
    return $this->autoGeoLocationEnabled;
  }
  
  public function setConnectionStatus($connectionStatus)
  {
    $this->connectionStatus = $connectionStatus;
  }
  
  public function getConnectionStatus()
  {
    return $this->connectionStatus;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setGeoLocation(GeoLocation $geoLocation)
  {
    $this->geoLocation = $geoLocation;
  }
  
  public function getGeoLocation()
  {
    return $this->geoLocation;
  }
  
  public function setHost(Host $host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
  }
  
  public function setHostname($hostname)
  {
    $this->hostname = $hostname;
  }
  
  public function getHostname()
  {
    return $this->hostname;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetworkInterfaces($networkInterfaces)
  {
    $this->networkInterfaces = $networkInterfaces;
  }
  
  public function getNetworkInterfaces()
  {
    return $this->networkInterfaces;
  }
  
  public function setOriginatingIp($originatingIp)
  {
    $this->originatingIp = $originatingIp;
  }
  
  public function getOriginatingIp()
  {
    return $this->originatingIp;
  }
  
  public function setProviderTags($providerTags)
  {
    $this->providerTags = $providerTags;
  }
  
  public function getProviderTags()
  {
    return $this->providerTags;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUpgradeAvailable($upgradeAvailable)
  {
    $this->upgradeAvailable = $upgradeAvailable;
  }
  
  public function getUpgradeAvailable()
  {
    return $this->upgradeAvailable;
  }
  
  public function setUpgradeType($upgradeType)
  {
    $this->upgradeType = $upgradeType;
  }
  
  public function getUpgradeType()
  {
    return $this->upgradeType;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(MonitoringPoint::class, 'Google_Service_NetworkManagement_MonitoringPoint');
