<?php


namespace Google\Service\AndroidEnterprise;

class ManagedProperty extends \Google\Collection
{
  protected $collection_key = 'valueStringArray';
  
  public $key;
  
  public $valueBool;
  protected $valueBundleType = ManagedPropertyBundle::class;
  protected $valueBundleDataType = '';
  protected $valueBundleArrayType = ManagedPropertyBundle::class;
  protected $valueBundleArrayDataType = 'array';
  
  public $valueInteger;
  
  public $valueString;
  
  public $valueStringArray;

  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setValueBool($valueBool)
  {
    $this->valueBool = $valueBool;
  }
  
  public function getValueBool()
  {
    return $this->valueBool;
  }
  
  public function setValueBundle(ManagedPropertyBundle $valueBundle)
  {
    $this->valueBundle = $valueBundle;
  }
  
  public function getValueBundle()
  {
    return $this->valueBundle;
  }
  
  public function setValueBundleArray($valueBundleArray)
  {
    $this->valueBundleArray = $valueBundleArray;
  }
  
  public function getValueBundleArray()
  {
    return $this->valueBundleArray;
  }
  
  public function setValueInteger($valueInteger)
  {
    $this->valueInteger = $valueInteger;
  }
  
  public function getValueInteger()
  {
    return $this->valueInteger;
  }
  
  public function setValueString($valueString)
  {
    $this->valueString = $valueString;
  }
  
  public function getValueString()
  {
    return $this->valueString;
  }
  
  public function setValueStringArray($valueStringArray)
  {
    $this->valueStringArray = $valueStringArray;
  }
  
  public function getValueStringArray()
  {
    return $this->valueStringArray;
  }
}


class_alias(ManagedProperty::class, 'Google_Service_AndroidEnterprise_ManagedProperty');
