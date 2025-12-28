<?php


namespace Google\Service\MyBusinessBusinessInformation;

class AttributeValueMetadata extends \Google\Model
{
  
  public $displayName;
  
  public $value;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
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


class_alias(AttributeValueMetadata::class, 'Google_Service_MyBusinessBusinessInformation_AttributeValueMetadata');
