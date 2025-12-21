<?php


namespace Google\Service\NetworkManagement;

class WebPath extends \Google\Collection
{
  protected $collection_key = 'providerTags';
  
  public $createTime;
  
  public $destination;
  
  public $displayName;
  
  public $interval;
  
  public $monitoringEnabled;
  
  public $monitoringPolicyDisplayName;
  
  public $monitoringPolicyId;
  
  public $monitoringStatus;
  
  public $name;
  protected $providerTagsType = ProviderTag::class;
  protected $providerTagsDataType = 'array';
  
  public $providerUiUri;
  
  public $relatedNetworkPathId;
  
  public $sourceMonitoringPointId;
  
  public $updateTime;
  
  public $workflowType;

  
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
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setInterval($interval)
  {
    $this->interval = $interval;
  }
  
  public function getInterval()
  {
    return $this->interval;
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
  
  public function setRelatedNetworkPathId($relatedNetworkPathId)
  {
    $this->relatedNetworkPathId = $relatedNetworkPathId;
  }
  
  public function getRelatedNetworkPathId()
  {
    return $this->relatedNetworkPathId;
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
  
  public function setWorkflowType($workflowType)
  {
    $this->workflowType = $workflowType;
  }
  
  public function getWorkflowType()
  {
    return $this->workflowType;
  }
}


class_alias(WebPath::class, 'Google_Service_NetworkManagement_WebPath');
