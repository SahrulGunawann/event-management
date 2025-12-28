<?php


namespace Google\Service\CloudHealthcare;

class Attribute extends \Google\Collection
{
  protected $collection_key = 'values';
  
  public $attributeDefinitionId;
  
  public $values;

  
  public function setAttributeDefinitionId($attributeDefinitionId)
  {
    $this->attributeDefinitionId = $attributeDefinitionId;
  }
  
  public function getAttributeDefinitionId()
  {
    return $this->attributeDefinitionId;
  }
  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(Attribute::class, 'Google_Service_CloudHealthcare_Attribute');
