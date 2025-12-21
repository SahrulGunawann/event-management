<?php


namespace Google\Service\ServiceNetworking;

class LabelDescriptor extends \Google\Model
{
  
  public const VALUE_TYPE_STRING = 'STRING';
  
  public const VALUE_TYPE_BOOL = 'BOOL';
  
  public const VALUE_TYPE_INT64 = 'INT64';
  
  public $description;
  
  public $key;
  
  public $valueType;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setValueType($valueType)
  {
    $this->valueType = $valueType;
  }
  
  public function getValueType()
  {
    return $this->valueType;
  }
}


class_alias(LabelDescriptor::class, 'Google_Service_ServiceNetworking_LabelDescriptor');
