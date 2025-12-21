<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ActionIncompatibleDataSchema extends \Google\Collection
{
  
  public const SCHEMA_CHANGE_SCHEMA_CHANGE_UNSPECIFIED = 'SCHEMA_CHANGE_UNSPECIFIED';
  
  public const SCHEMA_CHANGE_INCOMPATIBLE = 'INCOMPATIBLE';
  
  public const SCHEMA_CHANGE_MODIFIED = 'MODIFIED';
  protected $collection_key = 'sampledDataLocations';
  
  public $existingSchema;
  
  public $newSchema;
  
  public $sampledDataLocations;
  
  public $schemaChange;
  
  public $table;

  
  public function setExistingSchema($existingSchema)
  {
    $this->existingSchema = $existingSchema;
  }
  
  public function getExistingSchema()
  {
    return $this->existingSchema;
  }
  
  public function setNewSchema($newSchema)
  {
    $this->newSchema = $newSchema;
  }
  
  public function getNewSchema()
  {
    return $this->newSchema;
  }
  
  public function setSampledDataLocations($sampledDataLocations)
  {
    $this->sampledDataLocations = $sampledDataLocations;
  }
  
  public function getSampledDataLocations()
  {
    return $this->sampledDataLocations;
  }
  
  public function setSchemaChange($schemaChange)
  {
    $this->schemaChange = $schemaChange;
  }
  
  public function getSchemaChange()
  {
    return $this->schemaChange;
  }
  
  public function setTable($table)
  {
    $this->table = $table;
  }
  
  public function getTable()
  {
    return $this->table;
  }
}


class_alias(GoogleCloudDataplexV1ActionIncompatibleDataSchema::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ActionIncompatibleDataSchema');
