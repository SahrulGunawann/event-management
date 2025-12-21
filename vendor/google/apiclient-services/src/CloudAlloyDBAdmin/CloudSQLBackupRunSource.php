<?php


namespace Google\Service\CloudAlloyDBAdmin;

class CloudSQLBackupRunSource extends \Google\Model
{
  
  public $backupRunId;
  
  public $instanceId;
  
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
  
  public function setProject($project)
  {
    $this->project = $project;
  }
  
  public function getProject()
  {
    return $this->project;
  }
}


class_alias(CloudSQLBackupRunSource::class, 'Google_Service_CloudAlloyDBAdmin_CloudSQLBackupRunSource');
