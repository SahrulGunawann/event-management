<?php


namespace Google\Service\NetworkManagement;

class NetworkPath extends \Google\Collection
{
  protected $collection_key = 'providerTags';
  
  public $createTime;
  
  public $destination;
  protected $destinationGeoLocationType = GeoLocation::class;
  protected $destinationGeoLocationDataType = '';
  
  public $displayName;
  
  public $dualEnded;
  
  public $monitoringEnabled;
  
  public $monitoringPolicyDisplayName;
  
  public $monitoringPolicyId;
  
  public $monitoringStatus;
  
  public $name;
  
  public $networkProtocol;
  protected $providerTagsType = ProviderTag::class;
  protected $providerTagsDataType = 'array';
  
  public $providerUiUri;
  
  public $sourceMonitoringPointId;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDestination($destination)
  {
    $this->destination = $destination;
  }
  
  public function getDestination()
  {
    return $this->destination;
  }
  
  public function setDestinationGeoLocation(GeoLocation $destinationGeoLocation)
  {
    $this->destinationGeoLocation = $destinationGeoLocation;
  }
  
  public function getDestinationGeoLocation()
  {
    return $this->destinationGeoLocation;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setDualEnded($dualEnded)
  {
    $this->dualEnded = $dualEnded;
  }
  
  public function getDualEnded()
  {
    return $this->dualEnded;
  }
  
  public function setMonitoringEnabled($monitoringEnabled)
  {
    $this->monitoringEnabled = $monitoringEnabled;
  }
  
  public function getMonitoringEnabled()
  {
    return $this->monitoringEnabled;
  }
  
  public function setMonitoringPolicyDisplayName($monitoringPolicyDisplayName)
  {
    $this->monitoringPolicyDisplayName = $monitoringPolicyDisplayName;
  }
  
  public function getMonitoringPolicyDisplayName()
  {
    return $this->monitoringPolicyDisplayName;
  }
  
  public function setMonitoringPolicyId($monitoringPolicyId)
  {
    $this->monitoringPolicyId = $monitoringPolicyId;
  }
  
  public function getMonitoringPolicyId()
  {
    return $this->monitoringPolicyId;
  }
  
  public function setMonitoringStatus($monitoringStatus)
  {
    $this->monitoringStatus = $monitoringStatus;
  }
  
  public function getMonitoringStatus()
  {
    return $this->monitoringStatus;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetworkProtocol($networkProtocol)
  {
    $this->networkProtocol = $networkProtocol;
  }
  
  public function getNetworkProtocol()
  {
    return $this->networkProtocol;
  }
  
  public function setProviderTags($providerTags)
  {
    $this->providerTags = $providerTags;
  }
  
  public function getProviderTags()
  {
    return $this->providerTags;
  }
  
  public function setProviderUiUri($providerUiUri)
  {
    $this->providerUiUri = $providerUiUri;
  }
  
  public function getProviderUiUri()
  {
    return $this->providerUiUri;
  }
  
  public function setSourceMonitoringPointId($sourceMonitoringPointId)
  {
    $this->sourceMonitoringPointId = $sourceMonitoringPointId;
  }
  
  public function getSourceMonitoringPointId()
  {
    return $this->sourceMonitoringPointId;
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


class_alias(NetworkPath::class, 'Google_Service_NetworkManagement_NetworkPath');
