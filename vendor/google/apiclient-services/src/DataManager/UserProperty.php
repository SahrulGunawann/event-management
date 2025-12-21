<?php


namespace Google\Service\DataManager;

class UserProperty extends \Google\Model
{
  
  public $propertyName;
  
  public $value;

  
  public function setPropertyName($propertyName)
  {
    $this->propertyName = $propertyName;
  }
  
  public function getPropertyName()
  {
    return $this->propertyName;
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


class_alias(UserProperty::class, 'Google_Service_DataManager_UserProperty');
