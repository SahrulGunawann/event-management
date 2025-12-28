<?php


namespace Google\Service\AndroidEnterprise;

class AppRestrictionsSchemaRestriction extends \Google\Collection
{
  
  public const RESTRICTION_TYPE_bool = 'bool';
  
  public const RESTRICTION_TYPE_string = 'string';
  
  public const RESTRICTION_TYPE_integer = 'integer';
  
  public const RESTRICTION_TYPE_choice = 'choice';
  
  public const RESTRICTION_TYPE_multiselect = 'multiselect';
  
  public const RESTRICTION_TYPE_hidden = 'hidden';
  
  public const RESTRICTION_TYPE_bundle = 'bundle';
  
  public const RESTRICTION_TYPE_bundleArray = 'bundleArray';
  protected $collection_key = 'nestedRestriction';
  protected $defaultValueType = AppRestrictionsSchemaRestrictionRestrictionValue::class;
  protected $defaultValueDataType = '';
  
  public $description;
  
  public $entry;
  
  public $entryValue;
  
  public $key;
  protected $nestedRestrictionType = AppRestrictionsSchemaRestriction::class;
  protected $nestedRestrictionDataType = 'array';
  
  public $restrictionType;
  
  public $title;

  
  public function setDefaultValue(AppRestrictionsSchemaRestrictionRestrictionValue $defaultValue)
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
  
  public function setEntry($entry)
  {
    $this->entry = $entry;
  }
  
  public function getEntry()
  {
    return $this->entry;
  }
  
  public function setEntryValue($entryValue)
  {
    $this->entryValue = $entryValue;
  }
  
  public function getEntryValue()
  {
    return $this->entryValue;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setNestedRestriction($nestedRestriction)
  {
    $this->nestedRestriction = $nestedRestriction;
  }
  
  public function getNestedRestriction()
  {
    return $this->nestedRestriction;
  }
  
  public function setRestrictionType($restrictionType)
  {
    $this->restrictionType = $restrictionType;
  }
  
  public function getRestrictionType()
  {
    return $this->restrictionType;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(AppRestrictionsSchemaRestriction::class, 'Google_Service_AndroidEnterprise_AppRestrictionsSchemaRestriction');
