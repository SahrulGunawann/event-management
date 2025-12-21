<?php


namespace Google\Service\ShoppingContent;

class CustomAttribute extends \Google\Collection
{
  protected $collection_key = 'groupValues';
  protected $groupValuesType = CustomAttribute::class;
  protected $groupValuesDataType = 'array';
  
  public $name;
  
  public $value;

  
  public function setGroupValues($groupValues)
  {
    $this->groupValues = $groupValues;
  }
  
  public function getGroupValues()
  {
    return $this->groupValues;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(CustomAttribute::class, 'Google_Service_ShoppingContent_CustomAttribute');
