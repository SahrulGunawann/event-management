<?php


namespace Google\Service\DataprocMetastore;

class GoogleCloudMetastoreV2MoveTableToDatabaseRequest extends \Google\Model
{
  
  public $dbName;
  
  public $destinationDbName;
  
  public $tableName;

  
  public function setDbName($dbName)
  {
    $this->dbName = $dbName;
  }
  
  public function getDbName()
  {
    return $this->dbName;
  }
  
  public function setDestinationDbName($destinationDbName)
  {
    $this->destinationDbName = $destinationDbName;
  }
  
  public function getDestinationDbName()
  {
    return $this->destinationDbName;
  }
  
  public function setTableName($tableName)
  {
    $this->tableName = $tableName;
  }
  
  public function getTableName()
  {
    return $this->tableName;
  }
}


class_alias(GoogleCloudMetastoreV2MoveTableToDatabaseRequest::class, 'Google_Service_DataprocMetastore_GoogleCloudMetastoreV2MoveTableToDatabaseRequest');
