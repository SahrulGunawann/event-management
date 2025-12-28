<?php


namespace Google\Service\MigrationCenterAPI;

class DatabaseDetails extends \Google\Collection
{
  protected $collection_key = 'schemas';
  
  public $allocatedStorageBytes;
  
  public $databaseName;
  protected $parentDatabaseDeploymentType = DatabaseDetailsParentDatabaseDeployment::class;
  protected $parentDatabaseDeploymentDataType = '';
  protected $schemasType = DatabaseSchema::class;
  protected $schemasDataType = 'array';

  
  public function setAllocatedStorageBytes($allocatedStorageBytes)
  {
    $this->allocatedStorageBytes = $allocatedStorageBytes;
  }
  
  public function getAllocatedStorageBytes()
  {
    return $this->allocatedStorageBytes;
  }
  
  public function setDatabaseName($databaseName)
  {
    $this->databaseName = $databaseName;
  }
  
  public function getDatabaseName()
  {
    return $this->databaseName;
  }
  
  public function setParentDatabaseDeployment(DatabaseDetailsParentDatabaseDeployment $parentDatabaseDeployment)
  {
    $this->parentDatabaseDeployment = $parentDatabaseDeployment;
  }
  
  public function getParentDatabaseDeployment()
  {
    return $this->parentDatabaseDeployment;
  }
  
  public function setSchemas($schemas)
  {
    $this->schemas = $schemas;
  }
  
  public function getSchemas()
  {
    return $this->schemas;
  }
}


class_alias(DatabaseDetails::class, 'Google_Service_MigrationCenterAPI_DatabaseDetails');
