<?php


namespace Google\Service\MyBusinessBusinessInformation;

class Attribute extends \Google\Collection
{
  
  public const VALUE_TYPE_ATTRIBUTE_VALUE_TYPE_UNSPECIFIED = 'ATTRIBUTE_VALUE_TYPE_UNSPECIFIED';
  
  public const VALUE_TYPE_BOOL = 'BOOL';
  
  public const VALUE_TYPE_ENUM = 'ENUM';
  
  public const VALUE_TYPE_URL = 'URL';
  
  public const VALUE_TYPE_REPEATED_ENUM = 'REPEATED_ENUM';
  protected $collection_key = 'values';
  
  public $name;
  protected $repeatedEnumValueType = RepeatedEnumAttributeValue::class;
  protected $repeatedEnumValueDataType = '';
  protected $uriValuesType = UriAttributeValue::class;
  protected $uriValuesDataType = 'array';
  
  public $valueType;
  
  public $values;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRepeatedEnumValue(RepeatedEnumAttributeValue $repeatedEnumValue)
  {
    $this->repeatedEnumValue = $repeatedEnumValue;
  }
  
  public function getRepeatedEnumValue()
  {
    return $this->repeatedEnumValue;
  }
  
  public function setUriValues($uriValues)
  {
    $this->uriValues = $uriValues;
  }
  
  public function getUriValues()
  {
    return $this->uriValues;
  }
  
  public function setValueType($valueType)
  {
    $this->valueType = $valueType;
  }
  
  public function getValueType()
  {
    return $this->valueType;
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


class_alias(Attribute::class, 'Google_Service_MyBusinessBusinessInformation_Attribute');
