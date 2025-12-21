<?php


namespace Google\Service\DataprocMetastore;

class MigrationExecution extends \Google\Model
{
  protected $cloudSqlMigrationConfigType = CloudSQLMigrationConfig::class;
  protected $cloudSqlMigrationConfigDataType = '';
  
  public $createTime;
  
  public $endTime;
  
  public $name;
  
  public $phase;
  
  public $state;
  
  public $stateMessage;

  
  public function setCloudSqlMigrationConfig(CloudSQLMigrationConfig $cloudSqlMigrationConfig)
  {
    $this->cloudSqlMigrationConfig = $cloudSqlMigrationConfig;
  }
  
  public function getCloudSqlMigrationConfig()
  {
    return $this->cloudSqlMigrationConfig;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPhase($phase)
  {
    $this->phase = $phase;
  }
  
  public function getPhase()
  {
    return $this->phase;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateMessage($stateMessage)
  {
    $this->stateMessage = $stateMessage;
  }
  
  public function getStateMessage()
  {
    return $this->stateMessage;
  }
}


class_alias(MigrationExecution::class, 'Google_Service_DataprocMetastore_MigrationExecution');
