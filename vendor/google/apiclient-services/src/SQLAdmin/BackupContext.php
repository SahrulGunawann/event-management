<?php


namespace Google\Service\SQLAdmin;

class BackupContext extends \Google\Model
{
  
  public $backupId;
  
  public $kind;
  
  public $name;

  
  public function setBackupId($backupId)
  {
    $this->backupId = $backupId;
  }
  
  public function getBackupId()
  {
    return $this->backupId;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(BackupContext::class, 'Google_Service_SQLAdmin_BackupContext');
