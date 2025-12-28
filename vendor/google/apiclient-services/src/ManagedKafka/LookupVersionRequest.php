<?php


namespace Google\Service\ManagedKafka;

class LookupVersionRequest extends \Google\Collection
{
  
  public const SCHEMA_TYPE_SCHEMA_TYPE_UNSPECIFIED = 'SCHEMA_TYPE_UNSPECIFIED';
  
  public const SCHEMA_TYPE_AVRO = 'AVRO';
  
  public const SCHEMA_TYPE_JSON = 'JSON';
  
  public const SCHEMA_TYPE_PROTOBUF = 'PROTOBUF';
  protected $collection_key = 'references';
  
  public $deleted;
  
  public $normalize;
  protected $referencesType = SchemaReference::class;
  protected $referencesDataType = 'array';
  
  public $schema;
  
  public $schemaType;

  
  public function setDeleted($deleted)
  {
    $this->deleted = $deleted;
  }
  
  public function getDeleted()
  {
    return $this->deleted;
  }
  
  public function setNormalize($normalize)
  {
    $this->normalize = $normalize;
  }
  
  public function getNormalize()
  {
    return $this->normalize;
  }
  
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
}


class_alias(LookupVersionRequest::class, 'Google_Service_ManagedKafka_LookupVersionRequest');
