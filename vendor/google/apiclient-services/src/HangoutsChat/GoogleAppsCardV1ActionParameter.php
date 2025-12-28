<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1ActionParameter extends \Google\Model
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


class_alias(GoogleAppsCardV1ActionParameter::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1ActionParameter');
