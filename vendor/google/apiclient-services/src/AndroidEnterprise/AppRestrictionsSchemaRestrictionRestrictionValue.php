<?php


namespace Google\Service\AndroidEnterprise;

class AppRestrictionsSchemaRestrictionRestrictionValue extends \Google\Collection
{
  
  public const TYPE_bool = 'bool';
  
  public const TYPE_string = 'string';
  
  public const TYPE_integer = 'integer';
  
  public const TYPE_choice = 'choice';
  
  public const TYPE_multiselect = 'multiselect';
  
  public const TYPE_hidden = 'hidden';
  
  public const TYPE_bundle = 'bundle';
  
  public const TYPE_bundleArray = 'bundleArray';
  protected $collection_key = 'valueMultiselect';
  
  public $type;
  
  public $valueBool;
  
  public $valueInteger;
  
  public $valueMultiselect;
  
  public $valueString;

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setValueBool($valueBool)
  {
    $this->valueBool = $valueBool;
  }
  
  public function getValueBool()
  {
    return $this->valueBool;
  }
  
  public function setValueInteger($valueInteger)
  {
    $this->valueInteger = $valueInteger;
  }
  
  public function getValueInteger()
  {
    return $this->valueInteger;
  }
  
  public function setValueMultiselect($valueMultiselect)
  {
    $this->valueMultiselect = $valueMultiselect;
  }
  
  public function getValueMultiselect()
  {
    return $this->valueMultiselect;
  }
  
  public function setValueString($valueString)
  {
    $this->valueString = $valueString;
  }
  
  public function getValueString()
  {
    return $this->valueString;
  }
}


class_alias(AppRestrictionsSchemaRestrictionRestrictionValue::class, 'Google_Service_AndroidEnterprise_AppRestrictionsSchemaRestrictionRestrictionValue');
