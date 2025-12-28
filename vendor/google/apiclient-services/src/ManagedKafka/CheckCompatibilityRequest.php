<?php


namespace Google\Service\ManagedKafka;

class CheckCompatibilityRequest extends \Google\Collection
{
  
  public const SCHEMA_TYPE_SCHEMA_TYPE_UNSPECIFIED = 'SCHEMA_TYPE_UNSPECIFIED';
  
  public const SCHEMA_TYPE_AVRO = 'AVRO';
  
  public const SCHEMA_TYPE_JSON = 'JSON';
  
  public const SCHEMA_TYPE_PROTOBUF = 'PROTOBUF';
  protected $collection_key = 'references';
  protected $referencesType = SchemaReference::class;
  protected $referencesDataType = 'array';
  
  public $schema;
  
  public $schemaType;
  
  public $verbose;

  
  public function setReferences($references)
  {
    $this->references = $references;
  }
  
  public function getReferences()
  {
    return $this->references;
  }
  
  public function setSchema($schema)
  {
    $this->schema = $schema;
  }
  
  public function getSchema()
  {
    return $this->schema;
  }
  
  public function setSchemaType($schemaType)
  {
    $this->schemaType = $schemaType;
  }
  
  public function getSchemaType()
  {
    return $this->schemaType;
  }
  
  public function setVerbose($verbose)
  {
    $this->verbose = $verbose;
  }
  
  public function getVerbose()
  {
    return $this->verbose;
  }
}


class_alias(CheckCompatibilityRequest::class, 'Google_Service_ManagedKafka_CheckCompatibilityRequest');
