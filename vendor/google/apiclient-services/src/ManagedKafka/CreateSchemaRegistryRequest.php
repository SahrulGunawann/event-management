<?php


namespace Google\Service\ManagedKafka;

class CreateSchemaRegistryRequest extends \Google\Model
{
  protected $schemaRegistryType = SchemaRegistry::class;
  protected $schemaRegistryDataType = '';
  
  public $schemaRegistryId;

  
  public function setSchemaRegistry(SchemaRegistry $schemaRegistry)
  {
    $this->schemaRegistry = $schemaRegistry;
  }
  
  public function getSchemaRegistry()
  {
    return $this->schemaRegistry;
  }
  
  public function setSchemaRegistryId($schemaRegistryId)
  {
    $this->schemaRegistryId = $schemaRegistryId;
  }
  
  public function getSchemaRegistryId()
  {
    return $this->schemaRegistryId;
  }
}


class_alias(CreateSchemaRegistryRequest::class, 'Google_Service_ManagedKafka_CreateSchemaRegistryRequest');
