<?php


namespace Google\Service\ManagedKafka;

class SchemaVersion extends \Google\Collection
{
  
  public const SCHEMA_TYPE_SCHEMA_TYPE_UNSPECIFIED = 'SCHEMA_TYPE_UNSPECIFIED';
  
  public const SCHEMA_TYPE_AVRO = 'AVRO';
  
  public const SCHEMA_TYPE_JSON = 'JSON';
  
  public const SCHEMA_TYPE_PROTOBUF = 'PROTOBUF';
  protected $collection_key = 'references';
  
  public $id;
  protected $referencesType = SchemaReference::class;
  protected $referencesDataType = 'array';
  
  public $schema;
  
  public $schemaType;
  
  public $subject;
  
  public $version;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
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
  
  public function setSubject($subject)
  {
    $this->subject = $subject;
  }
  
  public function getSubject()
  {
    return $this->subject;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(SchemaVersion::class, 'Google_Service_ManagedKafka_SchemaVersion');
