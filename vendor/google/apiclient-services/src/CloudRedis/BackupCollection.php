<?php


namespace Google\Service\CloudRedis;

class BackupCollection extends \Google\Model
{
  
  public $cluster;
  
  public $clusterUid;
  
  public $createTime;
  
  public $kmsKey;
  
  public $lastBackupTime;
  
  public $name;
  
  public $totalBackupCount;
  
  public $totalBackupSizeBytes;
  
  public $uid;

  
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
  
  public function setKmsKey($kmsKey)
  {
    $this->kmsKey = $kmsKey;
  }
  
  public function getKmsKey()
  {
    return $this->kmsKey;
  }
  
  public function setLastBackupTime($lastBackupTime)
  {
    $this->lastBackupTime = $lastBackupTime;
  }
  
  public function getLastBackupTime()
  {
    return $this->lastBackupTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTotalBackupCount($totalBackupCount)
  {
    $this->totalBackupCount = $totalBackupCount;
  }
  
  public function getTotalBackupCount()
  {
    return $this->totalBackupCount;
  }
  
  public function setTotalBackupSizeBytes($totalBackupSizeBytes)
  {
    $this->totalBackupSizeBytes = $totalBackupSizeBytes;
  }
  
  public function getTotalBackupSizeBytes()
  {
    return $this->totalBackupSizeBytes;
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


class_alias(BackupCollection::class, 'Google_Service_CloudRedis_BackupCollection');
