<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p2beta1ProductKeyValue extends \Google\Model
{
  
  public $key;
  
  public $value;

  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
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


class_alias(GoogleCloudVisionV1p2beta1ProductKeyValue::class, 'Google_Service_Vision_GoogleCloudVisionV1p2beta1ProductKeyValue');
