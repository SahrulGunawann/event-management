<?php


namespace Google\Service\CloudSearch;

class DisplayedProperty extends \Google\Model
{
  
  public $propertyName;

  
  public function setPropertyName($propertyName)
  {
    $this->propertyName = $propertyName;
  }
  
  public function getPropertyName()
  {
    return $this->propertyName;
  }
}


class_alias(DisplayedProperty::class, 'Google_Service_CloudSearch_DisplayedProperty');
