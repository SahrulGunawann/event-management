<?php


namespace Google\Service\AppHub;

class ExtendedMetadataSchema extends \Google\Model
{
  
  public $jsonSchema;
  
  public $name;
  
  public $schemaVersion;

  
  public function setJsonSchema($jsonSchema)
  {
    $this->jsonSchema = $jsonSchema;
  }
  
  public function getJsonSchema()
  {
    return $this->jsonSchema;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSchemaVersion($schemaVersion)
  {
    $this->schemaVersion = $schemaVersion;
  }
  
  public function getSchemaVersion()
  {
    return $this->schemaVersion;
  }
}


class_alias(ExtendedMetadataSchema::class, 'Google_Service_AppHub_ExtendedMetadataSchema');
