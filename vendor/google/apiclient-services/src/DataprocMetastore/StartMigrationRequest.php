<?php


namespace Google\Service\DataprocMetastore;

class StartMigrationRequest extends \Google\Model
{
  protected $migrationExecutionType = MigrationExecution::class;
  protected $migrationExecutionDataType = '';
  
  public $requestId;

  
  public function setMigrationExecution(MigrationExecution $migrationExecution)
  {
    $this->migrationExecution = $migrationExecution;
  }
  
  public function getMigrationExecution()
  {
    return $this->migrationExecution;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(StartMigrationRequest::class, 'Google_Service_DataprocMetastore_StartMigrationRequest');
