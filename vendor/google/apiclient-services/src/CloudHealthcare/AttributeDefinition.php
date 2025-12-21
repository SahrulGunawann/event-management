<?php


namespace Google\Service\CloudHealthcare;

class AttributeDefinition extends \Google\Collection
{
  
  public const CATEGORY_CATEGORY_UNSPECIFIED = 'CATEGORY_UNSPECIFIED';
  
  public const CATEGORY_RESOURCE = 'RESOURCE';
  
  public const CATEGORY_REQUEST = 'REQUEST';
  protected $collection_key = 'consentDefaultValues';
  
  public $allowedValues;
  
  public $category;
  
  public $consentDefaultValues;
  
  public $dataMappingDefaultValue;
  
  public $description;
  
  public $name;

  
  public function setAllowedValues($allowedValues)
  {
    $this->allowedValues = $allowedValues;
  }
  
  public function getAllowedValues()
  {
    return $this->allowedValues;
  }
  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setConsentDefaultValues($consentDefaultValues)
  {
    $this->consentDefaultValues = $consentDefaultValues;
  }
  
  public function getConsentDefaultValues()
  {
    return $this->consentDefaultValues;
  }
  
  public function setDataMappingDefaultValue($dataMappingDefaultValue)
  {
    $this->dataMappingDefaultValue = $dataMappingDefaultValue;
  }
  
  public function getDataMappingDefaultValue()
  {
    return $this->dataMappingDefaultValue;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(AttributeDefinition::class, 'Google_Service_CloudHealthcare_AttributeDefinition');
