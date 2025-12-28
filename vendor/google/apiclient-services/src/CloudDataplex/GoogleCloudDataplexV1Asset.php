<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1Asset extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_ACTION_REQUIRED = 'ACTION_REQUIRED';
  
  public $createTime;
  
  public $description;
  protected $discoverySpecType = GoogleCloudDataplexV1AssetDiscoverySpec::class;
  protected $discoverySpecDataType = '';
  protected $discoveryStatusType = GoogleCloudDataplexV1AssetDiscoveryStatus::class;
  protected $discoveryStatusDataType = '';
  
  public $displayName;
  
  public $labels;
  
  public $name;
  protected $resourceSpecType = GoogleCloudDataplexV1AssetResourceSpec::class;
  protected $resourceSpecDataType = '';
  protected $resourceStatusType = GoogleCloudDataplexV1AssetResourceStatus::class;
  protected $resourceStatusDataType = '';
  protected $securityStatusType = GoogleCloudDataplexV1AssetSecurityStatus::class;
  protected $securityStatusDataType = '';
  
  public $state;
  
  public $uid;
  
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
  
  public function setDiscoverySpec(GoogleCloudDataplexV1AssetDiscoverySpec $discoverySpec)
  {
    $this->discoverySpec = $discoverySpec;
  }
  
  public function getDiscoverySpec()
  {
    return $this->discoverySpec;
  }
  
  public function setDiscoveryStatus(GoogleCloudDataplexV1AssetDiscoveryStatus $discoveryStatus)
  {
    $this->discoveryStatus = $discoveryStatus;
  }
  
  public function getDiscoveryStatus()
  {
    return $this->discoveryStatus;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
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
  
  public function setResourceSpec(GoogleCloudDataplexV1AssetResourceSpec $resourceSpec)
  {
    $this->resourceSpec = $resourceSpec;
  }
  
  public function getResourceSpec()
  {
    return $this->resourceSpec;
  }
  
  public function setResourceStatus(GoogleCloudDataplexV1AssetResourceStatus $resourceStatus)
  {
    $this->resourceStatus = $resourceStatus;
  }
  
  public function getResourceStatus()
  {
    return $this->resourceStatus;
  }
  
  public function setSecurityStatus(GoogleCloudDataplexV1AssetSecurityStatus $securityStatus)
  {
    $this->securityStatus = $securityStatus;
  }
  
  public function getSecurityStatus()
  {
    return $this->securityStatus;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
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


class_alias(GoogleCloudDataplexV1Asset::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1Asset');
