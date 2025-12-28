<?php


namespace Google\Service\CloudSearch;

class ObjectDefinition extends \Google\Collection
{
  protected $collection_key = 'propertyDefinitions';
  
  public $name;
  protected $optionsType = ObjectOptions::class;
  protected $optionsDataType = '';
  protected $propertyDefinitionsType = PropertyDefinition::class;
  protected $propertyDefinitionsDataType = 'array';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOptions(ObjectOptions $options)
  {
    $this->options = $options;
  }
  
  public function getOptions()
  {
    return $this->options;
  }
  
  public function setPropertyDefinitions($propertyDefinitions)
  {
    $this->propertyDefinitions = $propertyDefinitions;
  }
  
  public function getPropertyDefinitions()
  {
    return $this->propertyDefinitions;
  }
}


class_alias(ObjectDefinition::class, 'Google_Service_CloudSearch_ObjectDefinition');
