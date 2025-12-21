<?php


namespace Google\Service\Connectors;

class EntityType extends \Google\Collection
{
  protected $collection_key = 'operations';
  
  public $defaultSortBy;
  protected $fieldsType = Field::class;
  protected $fieldsDataType = 'array';
  protected $jsonSchemaType = JsonSchema::class;
  protected $jsonSchemaDataType = '';
  
  public $metadata;
  
  public $name;
  
  public $operations;

  
  public function setDefaultSortBy($defaultSortBy)
  {
    $this->defaultSortBy = $defaultSortBy;
  }
  
  public function getDefaultSortBy()
  {
    return $this->defaultSortBy;
  }
  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setJsonSchema(JsonSchema $jsonSchema)
  {
    $this->jsonSchema = $jsonSchema;
  }
  
  public function getJsonSchema()
  {
    return $this->jsonSchema;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOperations($operations)
  {
    $this->operations = $operations;
  }
  
  public function getOperations()
  {
    return $this->operations;
  }
}


class_alias(EntityType::class, 'Google_Service_Connectors_EntityType');
