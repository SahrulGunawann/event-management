<?php


namespace Google\Service\CloudRedis;

class BackupClusterRequest extends \Google\Model
{
  
  public $backupId;
  
  public $ttl;

  
  public function setBackupId($backupId)
  {
    $this->backupId = $backupId;
  }
  
  public function getBackupId()
  {
    return $this->backupId;
  }
  
  public function setTtl($ttl)
  {
    $this->ttl = $ttl;
  }
  
  public function getTtl()
  {
    return $this->ttl;
  }
}


class_alias(BackupClusterRequest::class, 'Google_Service_CloudRedis_BackupClusterRequest');
