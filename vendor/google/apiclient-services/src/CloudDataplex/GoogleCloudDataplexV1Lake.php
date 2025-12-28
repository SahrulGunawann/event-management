<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1Lake extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_ACTION_REQUIRED = 'ACTION_REQUIRED';
  protected $assetStatusType = GoogleCloudDataplexV1AssetStatus::class;
  protected $assetStatusDataType = '';
  
  public $createTime;
  
  public $description;
  
  public $displayName;
  
  public $labels;
  protected $metastoreType = GoogleCloudDataplexV1LakeMetastore::class;
  protected $metastoreDataType = '';
  protected $metastoreStatusType = GoogleCloudDataplexV1LakeMetastoreStatus::class;
  protected $metastoreStatusDataType = '';
  
  public $name;
  
  public $serviceAccount;
  
  public $state;
  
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
  
  public function setMetastore(GoogleCloudDataplexV1LakeMetastore $metastore)
  {
    $this->metastore = $metastore;
  }
  
  public function getMetastore()
  {
    return $this->metastore;
  }
  
  public function setMetastoreStatus(GoogleCloudDataplexV1LakeMetastoreStatus $metastoreStatus)
  {
    $this->metastoreStatus = $metastoreStatus;
  }
  
  public function getMetastoreStatus()
  {
    return $this->metastoreStatus;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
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


class_alias(GoogleCloudDataplexV1Lake::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1Lake');
