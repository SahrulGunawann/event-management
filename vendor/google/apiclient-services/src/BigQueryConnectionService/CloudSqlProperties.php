<?php


namespace Google\Service\BigQueryConnectionService;

class CloudSqlProperties extends \Google\Model
{
  
  public const TYPE_DATABASE_TYPE_UNSPECIFIED = 'DATABASE_TYPE_UNSPECIFIED';
  
  public const TYPE_POSTGRES = 'POSTGRES';
  
  public const TYPE_MYSQL = 'MYSQL';
  protected $credentialType = CloudSqlCredential::class;
  protected $credentialDataType = '';
  
  public $database;
  
  public $instanceId;
  
  public $serviceAccountId;
  
  public $type;

  
  public function setCredential(CloudSqlCredential $credential)
  {
    $this->credential = $credential;
  }
  
  public function getCredential()
  {
    return $this->credential;
  }
  
  public function setDatabase($database)
  {
    $this->database = $database;
  }
  
  public function getDatabase()
  {
    return $this->database;
  }
  
  public function setInstanceId($instanceId)
  {
    $this->instanceId = $instanceId;
  }
  
  public function getInstanceId()
  {
    return $this->instanceId;
  }
  
  public function setServiceAccountId($serviceAccountId)
  {
    $this->serviceAccountId = $serviceAccountId;
  }
  
  public function getServiceAccountId()
  {
    return $this->serviceAccountId;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(CloudSqlProperties::class, 'Google_Service_BigQueryConnectionService_CloudSqlProperties');
