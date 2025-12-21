<?php


namespace Google\Service\Backupdr;

class InitiateBackupResponse extends \Google\Model
{
  
  public $backup;
  
  public $baseBackupGenerationId;
  
  public $newBackupGenerationId;

  
  public function setBackup($backup)
  {
    $this->backup = $backup;
  }
  
  public function getBackup()
  {
    return $this->backup;
  }
  
  public function setBaseBackupGenerationId($baseBackupGenerationId)
  {
    $this->baseBackupGenerationId = $baseBackupGenerationId;
  }
  
  public function getBaseBackupGenerationId()
  {
    return $this->baseBackupGenerationId;
  }
  
  public function setNewBackupGenerationId($newBackupGenerationId)
  {
    $this->newBackupGenerationId = $newBackupGenerationId;
  }
  
  public function getNewBackupGenerationId()
  {
    return $this->newBackupGenerationId;
  }
}


class_alias(InitiateBackupResponse::class, 'Google_Service_Backupdr_InitiateBackupResponse');
