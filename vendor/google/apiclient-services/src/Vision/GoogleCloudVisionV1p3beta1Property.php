<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p3beta1Property extends \Google\Model
{
  
  public $name;
  
  public $uint64Value;
  
  public $value;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setUint64Value($uint64Value)
  {
    $this->uint64Value = $uint64Value;
  }
  
  public function getUint64Value()
  {
    return $this->uint64Value;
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


class_alias(GoogleCloudVisionV1p3beta1Property::class, 'Google_Service_Vision_GoogleCloudVisionV1p3beta1Property');
