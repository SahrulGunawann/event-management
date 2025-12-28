<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1Zone extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_ACTION_REQUIRED = 'ACTION_REQUIRED';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_RAW = 'RAW';
  
  public const TYPE_CURATED = 'CURATED';
  protected $assetStatusType = GoogleCloudDataplexV1AssetStatus::class;
  protected $assetStatusDataType = '';
  
  public $createTime;
  
  public $description;
  protected $discoverySpecType = GoogleCloudDataplexV1ZoneDiscoverySpec::class;
  protected $discoverySpecDataType = '';
  
  public $displayName;
  
  public $labels;
  
  public $name;
  protected $resourceSpecType = GoogleCloudDataplexV1ZoneResourceSpec::class;
  protected $resourceSpecDataType = '';
  
  public $state;
  
  public $type;
  
  public $uid;
  
  public $updateTime;

  
  public function setAssetStatus(GoogleCloudDataplexV1AssetStatus $assetStatus)
  {
    $this->assetStatus = $assetStatus;
  }
  
  public function getAssetStatus()
  {
    return $this->assetStatus;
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
  
  public function setDiscoverySpec(GoogleCloudDataplexV1ZoneDiscoverySpec $discoverySpec)
  {
    $this->discoverySpec = $discoverySpec;
  }
  
  public function getDiscoverySpec()
  {
    return $this->discoverySpec;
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
  
  public function setResourceSpec(GoogleCloudDataplexV1ZoneResourceSpec $resourceSpec)
  {
    $this->resourceSpec = $resourceSpec;
  }
  
  public function getResourceSpec()
  {
    return $this->resourceSpec;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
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


class_alias(GoogleCloudDataplexV1Zone::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1Zone');
