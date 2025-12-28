<?php


namespace Google\Service\Spanner;

class BackupInfo extends \Google\Model
{
  
  public $backup;
  
  public $createTime;
  
  public $sourceDatabase;
  
  public $versionTime;

  
  public function setBackup($backup)
  {
    $this->backup = $backup;
  }
  
  public function getBackup()
  {
    return $this->backup;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setSourceDatabase($sourceDatabase)
  {
    $this->sourceDatabase = $sourceDatabase;
  }
  
  public function getSourceDatabase()
  {
    return $this->sourceDatabase;
  }
  
  public function setVersionTime($versionTime)
  {
    $this->versionTime = $versionTime;
  }
  
  public function getVersionTime()
  {
    return $this->versionTime;
  }
}


class_alias(BackupInfo::class, 'Google_Service_Spanner_BackupInfo');
