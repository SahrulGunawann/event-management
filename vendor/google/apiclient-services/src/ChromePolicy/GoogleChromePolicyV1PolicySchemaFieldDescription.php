<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyV1PolicySchemaFieldDescription extends \Google\Collection
{
  protected $collection_key = 'requiredItems';
  
  public $description;
  
  public $field;
  protected $fieldDependenciesType = GoogleChromePolicyV1PolicySchemaFieldDependencies::class;
  protected $fieldDependenciesDataType = 'array';
  
  public $fieldDescription;
  
  public $inputConstraint;
  protected $knownValueDescriptionsType = GoogleChromePolicyV1PolicySchemaFieldKnownValueDescription::class;
  protected $knownValueDescriptionsDataType = 'array';
  
  public $name;
  protected $nestedFieldDescriptionsType = GoogleChromePolicyV1PolicySchemaFieldDescription::class;
  protected $nestedFieldDescriptionsDataType = 'array';
  protected $requiredItemsType = GoogleChromePolicyV1PolicySchemaRequiredItems::class;
  protected $requiredItemsDataType = 'array';

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setField($field)
  {
    $this->field = $field;
  }
  
  public function getField()
  {
    return $this->field;
  }
  
  public function setFieldDependencies($fieldDependencies)
  {
    $this->fieldDependencies = $fieldDependencies;
  }
  
  public function getFieldDependencies()
  {
    return $this->fieldDependencies;
  }
  
  public function setFieldDescription($fieldDescription)
  {
    $this->fieldDescription = $fieldDescription;
  }
  
  public function getFieldDescription()
  {
    return $this->fieldDescription;
  }
  
  public function setInputConstraint($inputConstraint)
  {
    $this->inputConstraint = $inputConstraint;
  }
  
  public function getInputConstraint()
  {
    return $this->inputConstraint;
  }
  
  public function setKnownValueDescriptions($knownValueDescriptions)
  {
    $this->knownValueDescriptions = $knownValueDescriptions;
  }
  
  public function getKnownValueDescriptions()
  {
    return $this->knownValueDescriptions;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNestedFieldDescriptions($nestedFieldDescriptions)
  {
    $this->nestedFieldDescriptions = $nestedFieldDescriptions;
  }
  
  public function getNestedFieldDescriptions()
  {
    return $this->nestedFieldDescriptions;
  }
  
  public function setRequiredItems($requiredItems)
  {
    $this->requiredItems = $requiredItems;
  }
  
  public function getRequiredItems()
  {
    return $this->requiredItems;
  }
}


class_alias(GoogleChromePolicyV1PolicySchemaFieldDescription::class, 'Google_Service_ChromePolicy_GoogleChromePolicyV1PolicySchemaFieldDescription');
