<?php


namespace Google\Service\Connectors;

class RuntimeEntitySchema extends \Google\Collection
{
  protected $collection_key = 'fields';
  
  public $entity;
  protected $fieldsType = Field::class;
  protected $fieldsDataType = 'array';

  
  public function setEntity($entity)
  {
    $this->entity = $entity;
  }
  
  public function getEntity()
  {
    return $this->entity;
  }
  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
}


class_alias(RuntimeEntitySchema::class, 'Google_Service_Connectors_RuntimeEntitySchema');
