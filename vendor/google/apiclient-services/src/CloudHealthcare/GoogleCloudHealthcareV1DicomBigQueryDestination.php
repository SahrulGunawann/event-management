<?php


namespace Google\Service\CloudHealthcare;

class GoogleCloudHealthcareV1DicomBigQueryDestination extends \Google\Model
{
  
  public const WRITE_DISPOSITION_WRITE_DISPOSITION_UNSPECIFIED = 'WRITE_DISPOSITION_UNSPECIFIED';
  
  public const WRITE_DISPOSITION_WRITE_EMPTY = 'WRITE_EMPTY';
  
  public const WRITE_DISPOSITION_WRITE_TRUNCATE = 'WRITE_TRUNCATE';
  
  public const WRITE_DISPOSITION_WRITE_APPEND = 'WRITE_APPEND';
  
  public $force;
  
  public $includeSourceStore;
  protected $schemaFlattenedType = SchemaFlattened::class;
  protected $schemaFlattenedDataType = '';
  protected $schemaJsonType = SchemaJSON::class;
  protected $schemaJsonDataType = '';
  
  public $tableUri;
  
  public $writeDisposition;

  
  public function setForce($force)
  {
    $this->force = $force;
  }
  
  public function getForce()
  {
    return $this->force;
  }
  
  public function setIncludeSourceStore($includeSourceStore)
  {
    $this->includeSourceStore = $includeSourceStore;
  }
  
  public function getIncludeSourceStore()
  {
    return $this->includeSourceStore;
  }
  
  public function setSchemaFlattened(SchemaFlattened $schemaFlattened)
  {
    $this->schemaFlattened = $schemaFlattened;
  }
  
  public function getSchemaFlattened()
  {
    return $this->schemaFlattened;
  }
  
  public function setSchemaJson(SchemaJSON $schemaJson)
  {
    $this->schemaJson = $schemaJson;
  }
  
  public function getSchemaJson()
  {
    return $this->schemaJson;
  }
  
  public function setTableUri($tableUri)
  {
    $this->tableUri = $tableUri;
  }
  
  public function getTableUri()
  {
    return $this->tableUri;
  }
  
  public function setWriteDisposition($writeDisposition)
  {
    $this->writeDisposition = $writeDisposition;
  }
  
  public function getWriteDisposition()
  {
    return $this->writeDisposition;
  }
}


class_alias(GoogleCloudHealthcareV1DicomBigQueryDestination::class, 'Google_Service_CloudHealthcare_GoogleCloudHealthcareV1DicomBigQueryDestination');
