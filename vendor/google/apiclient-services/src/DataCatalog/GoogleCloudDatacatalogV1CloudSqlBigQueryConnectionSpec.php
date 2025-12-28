<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1CloudSqlBigQueryConnectionSpec extends \Google\Model
{
  
  public const TYPE_DATABASE_TYPE_UNSPECIFIED = 'DATABASE_TYPE_UNSPECIFIED';
  
  public const TYPE_POSTGRES = 'POSTGRES';
  
  public const TYPE_MYSQL = 'MYSQL';
  
  public $database;
  
  public $instanceId;
  
  public $type;

  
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
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudDatacatalogV1CloudSqlBigQueryConnectionSpec::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1CloudSqlBigQueryConnectionSpec');
