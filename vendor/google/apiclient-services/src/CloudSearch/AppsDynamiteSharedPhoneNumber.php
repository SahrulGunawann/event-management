<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedPhoneNumber extends \Google\Model
{
  
  public $type;
  
  public $value;

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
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


class_alias(AppsDynamiteSharedPhoneNumber::class, 'Google_Service_CloudSearch_AppsDynamiteSharedPhoneNumber');
