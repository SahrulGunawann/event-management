<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ProductAttributeValue extends \Google\Model
{
  
  public $name;
  
  public $value;

  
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


class_alias(GoogleCloudRetailV2ProductAttributeValue::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ProductAttributeValue');
