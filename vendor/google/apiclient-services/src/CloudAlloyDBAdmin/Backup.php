<?php


namespace Google\Service\CloudAlloyDBAdmin;

class Backup extends \Google\Model
{
  
  public const DATABASE_VERSION_DATABASE_VERSION_UNSPECIFIED = 'DATABASE_VERSION_UNSPECIFIED';
  
  public const DATABASE_VERSION_POSTGRES_13 = 'POSTGRES_13';
  
  public const DATABASE_VERSION_POSTGRES_14 = 'POSTGRES_14';
  
  public const DATABASE_VERSION_POSTGRES_15 = 'POSTGRES_15';
  
  public const DATABASE_VERSION_POSTGRES_16 = 'POSTGRES_16';
  
  public const DATABASE_VERSION_POSTGRES_17 = 'POSTGRES_17';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_READY = 'READY';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_DELETING = 'DELETING';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_ON_DEMAND = 'ON_DEMAND';
  
  public const TYPE_AUTOMATED = 'AUTOMATED';
  
  public const TYPE_CONTINUOUS = 'CONTINUOUS';
  
  public $annotations;
  
  public $clusterName;
  
  public $clusterUid;
  
  public $createCompletionTime;
  
  public $createTime;
  
  public $databaseVersion;
  
  public $deleteTime;
  
  public $description;
  
  public $displayName;
  protected $encryptionConfigType = EncryptionConfig::class;
  protected $encryptionConfigDataType = '';
  protected $encryptionInfoType = EncryptionInfo::class;
  protected $encryptionInfoDataType = '';
  
  public $etag;
  protected $expiryQuantityType = QuantityBasedExpiry::class;
  protected $expiryQuantityDataType = '';
  
  public $expiryTime;
  
  public $labels;
  
  public $name;
  
  public $reconciling;
  
  public $satisfiesPzs;
  
  public $sizeBytes;
  
  public $state;
  
  public $tags;
  
  public $type;
  
  public $uid;
  
  public $updateTime;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setClusterName($clusterName)
  {
    $this->clusterName = $clusterName;
  }
  
  public function getClusterName()
  {
    return $this->clusterName;
  }
  
  public function setClusterUid($clusterUid)
  {
    $this->clusterUid = $clusterUid;
  }
  
  public function getClusterUid()
  {
    return $this->clusterUid;
  }
  
  public function setCreateCompletionTime($createCompletionTime)
  {
    $this->createCompletionTime = $createCompletionTime;
  }
  
  public function getCreateCompletionTime()
  {
    return $this->createCompletionTime;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDatabaseVersion($databaseVersion)
  {
    $this->databaseVersion = $databaseVersion;
  }
  
  public function getDatabaseVersion()
  {
    return $this->databaseVersion;
  }
  
  public function setDeleteTime($deleteTime)
  {
    $this->deleteTime = $deleteTime;
  }
  
  public function getDeleteTime()
  {
    return $this->deleteTime;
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
  
  public function setEncryptionConfig(EncryptionConfig $encryptionConfig)
  {
    $this->encryptionConfig = $encryptionConfig;
  }
  
  public function getEncryptionConfig()
  {
    return $this->encryptionConfig;
  }
  
  public function setEncryptionInfo(EncryptionInfo $encryptionInfo)
  {
    $this->encryptionInfo = $encryptionInfo;
  }
  
  public function getEncryptionInfo()
  {
    return $this->encryptionInfo;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setExpiryQuantity(QuantityBasedExpiry $expiryQuantity)
  {
    $this->expiryQuantity = $expiryQuantity;
  }
  
  public function getExpiryQuantity()
  {
    return $this->expiryQuantity;
  }
  
  public function setExpiryTime($expiryTime)
  {
    $this->expiryTime = $expiryTime;
  }
  
  public function getExpiryTime()
  {
    return $this->expiryTime;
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
  
  public function setReconciling($reconciling)
  {
    $this->reconciling = $reconciling;
  }
  
  public function getReconciling()
  {
    return $this->reconciling;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setSizeBytes($sizeBytes)
  {
    $this->sizeBytes = $sizeBytes;
  }
  
  public function getSizeBytes()
  {
    return $this->sizeBytes;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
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


class_alias(Backup::class, 'Google_Service_CloudAlloyDBAdmin_Backup');
