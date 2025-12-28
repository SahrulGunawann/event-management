<?php


namespace Google\Service\CloudSearch;

class Schema extends \Google\Collection
{
  protected $collection_key = 'operationIds';
  protected $objectDefinitionsType = ObjectDefinition::class;
  protected $objectDefinitionsDataType = 'array';
  
  public $operationIds;

  
  public function setObjectDefinitions($objectDefinitions)
  {
    $this->objectDefinitions = $objectDefinitions;
  }
  
  public function getObjectDefinitions()
  {
    return $this->objectDefinitions;
  }
  
  public function setOperationIds($operationIds)
  {
    $this->operationIds = $operationIds;
  }
  
  public function getOperationIds()
  {
    return $this->operationIds;
  }
}


class_alias(Schema::class, 'Google_Service_CloudSearch_Schema');
