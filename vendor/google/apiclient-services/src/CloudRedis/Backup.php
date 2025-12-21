<?php


namespace Google\Service\CloudRedis;

class Backup extends \Google\Collection
{
  
  public const BACKUP_TYPE_BACKUP_TYPE_UNSPECIFIED = 'BACKUP_TYPE_UNSPECIFIED';
  
  public const BACKUP_TYPE_ON_DEMAND = 'ON_DEMAND';
  
  public const BACKUP_TYPE_AUTOMATED = 'AUTOMATED';
  
  public const NODE_TYPE_NODE_TYPE_UNSPECIFIED = 'NODE_TYPE_UNSPECIFIED';
  
  public const NODE_TYPE_REDIS_SHARED_CORE_NANO = 'REDIS_SHARED_CORE_NANO';
  
  public const NODE_TYPE_REDIS_HIGHMEM_MEDIUM = 'REDIS_HIGHMEM_MEDIUM';
  
  public const NODE_TYPE_REDIS_HIGHMEM_XLARGE = 'REDIS_HIGHMEM_XLARGE';
  
  public const NODE_TYPE_REDIS_STANDARD_SMALL = 'REDIS_STANDARD_SMALL';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_SUSPENDED = 'SUSPENDED';
  protected $collection_key = 'backupFiles';
  protected $backupFilesType = BackupFile::class;
  protected $backupFilesDataType = 'array';
  
  public $backupType;
  
  public $cluster;
  
  public $clusterUid;
  
  public $createTime;
  protected $encryptionInfoType = EncryptionInfo::class;
  protected $encryptionInfoDataType = '';
  
  public $engineVersion;
  
  public $expireTime;
  
  public $name;
  
  public $nodeType;
  
  public $replicaCount;
  
  public $shardCount;
  
  public $state;
  
  public $totalSizeBytes;
  
  public $uid;

  
  public function setBackupFiles($backupFiles)
  {
    $this->backupFiles = $backupFiles;
  }
  
  public function getBackupFiles()
  {
    return $this->backupFiles;
  }
  
  public function setBackupType($backupType)
  {
    $this->backupType = $backupType;
  }
  
  public function getBackupType()
  {
    return $this->backupType;
  }
  
  public function setCluster($cluster)
  {
    $this->cluster = $cluster;
  }
  
  public function getCluster()
  {
    return $this->cluster;
  }
  
  public function setClusterUid($clusterUid)
  {
    $this->clusterUid = $clusterUid;
  }
  
  public function getClusterUid()
  {
    return $this->clusterUid;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEncryptionInfo(EncryptionInfo $encryptionInfo)
  {
    $this->encryptionInfo = $encryptionInfo;
  }
  
  public function getEncryptionInfo()
  {
    return $this->encryptionInfo;
  }
  
  public function setEngineVersion($engineVersion)
  {
    $this->engineVersion = $engineVersion;
  }
  
  public function getEngineVersion()
  {
    return $this->engineVersion;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNodeType($nodeType)
  {
    $this->nodeType = $nodeType;
  }
  
  public function getNodeType()
  {
    return $this->nodeType;
  }
  
  public function setReplicaCount($replicaCount)
  {
    $this->replicaCount = $replicaCount;
  }
  
  public function getReplicaCount()
  {
    return $this->replicaCount;
  }
  
  public function setShardCount($shardCount)
  {
    $this->shardCount = $shardCount;
  }
  
  public function getShardCount()
  {
    return $this->shardCount;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTotalSizeBytes($totalSizeBytes)
  {
    $this->totalSizeBytes = $totalSizeBytes;
  }
  
  public function getTotalSizeBytes()
  {
    return $this->totalSizeBytes;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
}


class_alias(Backup::class, 'Google_Service_CloudRedis_Backup');
