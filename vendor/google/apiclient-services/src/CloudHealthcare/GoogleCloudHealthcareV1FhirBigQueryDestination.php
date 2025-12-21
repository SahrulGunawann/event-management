<?php


namespace Google\Service\CloudHealthcare;

class GoogleCloudHealthcareV1FhirBigQueryDestination extends \Google\Model
{
  
  public const WRITE_DISPOSITION_WRITE_DISPOSITION_UNSPECIFIED = 'WRITE_DISPOSITION_UNSPECIFIED';
  
  public const WRITE_DISPOSITION_WRITE_EMPTY = 'WRITE_EMPTY';
  
  public const WRITE_DISPOSITION_WRITE_TRUNCATE = 'WRITE_TRUNCATE';
  
  public const WRITE_DISPOSITION_WRITE_APPEND = 'WRITE_APPEND';
  
  public $datasetUri;
  
  public $force;
  protected $schemaConfigType = SchemaConfig::class;
  protected $schemaConfigDataType = '';
  
  public $writeDisposition;

  
  public function setDatasetUri($datasetUri)
  {
    $this->datasetUri = $datasetUri;
  }
  
  public function getDatasetUri()
  {
    return $this->datasetUri;
  }
  
  public function setForce($force)
  {
    $this->force = $force;
  }
  
  public function getForce()
  {
    return $this->force;
  }
  
  public function setSchemaConfig(SchemaConfig $schemaConfig)
  {
    $this->schemaConfig = $schemaConfig;
  }
  
  public function getSchemaConfig()
  {
    return $this->schemaConfig;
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


class_alias(GoogleCloudHealthcareV1FhirBigQueryDestination::class, 'Google_Service_CloudHealthcare_GoogleCloudHealthcareV1FhirBigQueryDestination');
