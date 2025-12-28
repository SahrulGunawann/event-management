<?php


namespace Google\Service\CloudHealthcare;

class ListAttributeDefinitionsResponse extends \Google\Collection
{
  protected $collection_key = 'attributeDefinitions';
  protected $attributeDefinitionsType = AttributeDefinition::class;
  protected $attributeDefinitionsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAttributeDefinitions($attributeDefinitions)
  {
    $this->attributeDefinitions = $attributeDefinitions;
  }
  
  public function getAttributeDefinitions()
  {
    return $this->attributeDefinitions;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListAttributeDefinitionsResponse::class, 'Google_Service_CloudHealthcare_ListAttributeDefinitionsResponse');
