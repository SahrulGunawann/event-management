<?php


namespace Google\Service\AndroidManagement;

class ManagedProperty extends \Google\Collection
{
  
  public const TYPE_MANAGED_PROPERTY_TYPE_UNSPECIFIED = 'MANAGED_PROPERTY_TYPE_UNSPECIFIED';
  
  public const TYPE_BOOL = 'BOOL';
  
  public const TYPE_STRING = 'STRING';
  
  public const TYPE_INTEGER = 'INTEGER';
  
  public const TYPE_CHOICE = 'CHOICE';
  
  public const TYPE_MULTISELECT = 'MULTISELECT';
  
  public const TYPE_HIDDEN = 'HIDDEN';
  
  public const TYPE_BUNDLE = 'BUNDLE';
  
  public const TYPE_BUNDLE_ARRAY = 'BUNDLE_ARRAY';
  protected $collection_key = 'nestedProperties';
  
  public $defaultValue;
  
  public $description;
  protected $entriesType = ManagedPropertyEntry::class;
  protected $entriesDataType = 'array';
  
  public $key;
  protected $nestedPropertiesType = ManagedProperty::class;
  protected $nestedPropertiesDataType = 'array';
  
  public $title;
  
  public $type;

  
  public function setDefaultValue($defaultValue)
  {
    $this->defaultValue = $defaultValue;
  }
  
  public function getDefaultValue()
  {
    return $this->defaultValue;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEntries($entries)
  {
    $this->entries = $entries;
  }
  
  public function getEntries()
  {
    return $this->entries;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setNestedProperties($nestedProperties)
  {
    $this->nestedProperties = $nestedProperties;
  }
  
  public function getNestedProperties()
  {
    return $this->nestedProperties;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(ManagedProperty::class, 'Google_Service_AndroidManagement_ManagedProperty');
