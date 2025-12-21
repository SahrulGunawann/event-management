<?php


namespace Google\Service\CloudSearch;

class GoogleChatV1WidgetMarkupFormActionActionParameter extends \Google\Model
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


class_alias(GoogleChatV1WidgetMarkupFormActionActionParameter::class, 'Google_Service_CloudSearch_GoogleChatV1WidgetMarkupFormActionActionParameter');
