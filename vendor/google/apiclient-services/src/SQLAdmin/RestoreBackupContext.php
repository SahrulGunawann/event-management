<?php


namespace Google\Service\SQLAdmin;

class RestoreBackupContext extends \Google\Model
{
  
  public $backupRunId;
  
  public $instanceId;
  
  public $kind;
  
  public $project;

  
  public function setBackupRunId($backupRunId)
  {
    $this->backupRunId = $backupRunId;
  }
  
  public function getBackupRunId()
  {
    return $this->backupRunId;
  }
  
  public function setInstanceId($instanceId)
  {
    $this->instanceId = $instanceId;
  }
  
  public function getInstanceId()
  {
    return $this->instanceId;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setProject($project)
  {
    $this->project = $project;
  }
  
  public function getProject()
  {
    return $this->project;
  }
}


class_alias(RestoreBackupContext::class, 'Google_Service_SQLAdmin_RestoreBackupContext');
