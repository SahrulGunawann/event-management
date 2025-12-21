<?php


namespace Google\Service\CloudFilestore;

class Backup extends \Google\Model
{
  
  public const FILE_SYSTEM_PROTOCOL_FILE_PROTOCOL_UNSPECIFIED = 'FILE_PROTOCOL_UNSPECIFIED';
  
  public const FILE_SYSTEM_PROTOCOL_NFS_V3 = 'NFS_V3';
  
  public const FILE_SYSTEM_PROTOCOL_NFS_V4_1 = 'NFS_V4_1';
  
  public const SOURCE_INSTANCE_TIER_TIER_UNSPECIFIED = 'TIER_UNSPECIFIED';
  
  public const SOURCE_INSTANCE_TIER_STANDARD = 'STANDARD';
  
  public const SOURCE_INSTANCE_TIER_PREMIUM = 'PREMIUM';
  
  public const SOURCE_INSTANCE_TIER_BASIC_HDD = 'BASIC_HDD';
  
  public const SOURCE_INSTANCE_TIER_BASIC_SSD = 'BASIC_SSD';
  
  public const SOURCE_INSTANCE_TIER_HIGH_SCALE_SSD = 'HIGH_SCALE_SSD';
  
  public const SOURCE_INSTANCE_TIER_ENTERPRISE = 'ENTERPRISE';
  
  public const SOURCE_INSTANCE_TIER_ZONAL = 'ZONAL';
  
  public const SOURCE_INSTANCE_TIER_REGIONAL = 'REGIONAL';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_FINALIZING = 'FINALIZING';
  
  public const STATE_READY = 'READY';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_INVALID = 'INVALID';
  
  public $capacityGb;
  
  public $createTime;
  
  public $description;
  
  public $downloadBytes;
  
  public $fileSystemProtocol;
  
  public $kmsKey;
  
  public $labels;
  
  public $name;
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $sourceFileShare;
  
  public $sourceInstance;
  
  public $sourceInstanceTier;
  
  public $state;
  
  public $storageBytes;
  
  public $tags;

  
  public function setCapacityGb($capacityGb)
  {
    $this->capacityGb = $capacityGb;
  }
  
  public function getCapacityGb()
  {
    return $this->capacityGb;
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
  
  public function setDownloadBytes($downloadBytes)
  {
    $this->downloadBytes = $downloadBytes;
  }
  
  public function getDownloadBytes()
  {
    return $this->downloadBytes;
  }
  
  public function setFileSystemProtocol($fileSystemProtocol)
  {
    $this->fileSystemProtocol = $fileSystemProtocol;
  }
  
  public function getFileSystemProtocol()
  {
    return $this->fileSystemProtocol;
  }
  
  public function setKmsKey($kmsKey)
  {
    $this->kmsKey = $kmsKey;
  }
  
  public function getKmsKey()
  {
    return $this->kmsKey;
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
  
  public function setSatisfiesPzi($satisfiesPzi)
  {
    $this->satisfiesPzi = $satisfiesPzi;
  }
  
  public function getSatisfiesPzi()
  {
    return $this->satisfiesPzi;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setSourceFileShare($sourceFileShare)
  {
    $this->sourceFileShare = $sourceFileShare;
  }
  
  public function getSourceFileShare()
  {
    return $this->sourceFileShare;
  }
  
  public function setSourceInstance($sourceInstance)
  {
    $this->sourceInstance = $sourceInstance;
  }
  
  public function getSourceInstance()
  {
    return $this->sourceInstance;
  }
  
  public function setSourceInstanceTier($sourceInstanceTier)
  {
    $this->sourceInstanceTier = $sourceInstanceTier;
  }
  
  public function getSourceInstanceTier()
  {
    return $this->sourceInstanceTier;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStorageBytes($storageBytes)
  {
    $this->storageBytes = $storageBytes;
  }
  
  public function getStorageBytes()
  {
    return $this->storageBytes;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
}


class_alias(Backup::class, 'Google_Service_CloudFilestore_Backup');
