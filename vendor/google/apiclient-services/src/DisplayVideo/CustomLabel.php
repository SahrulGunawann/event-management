<?php


namespace Google\Service\DisplayVideo;

class CustomLabel extends \Google\Model
{
  
  public const KEY_CUSTOM_LABEL_KEY_UNSPECIFIED = 'CUSTOM_LABEL_KEY_UNSPECIFIED';
  
  public const KEY_CUSTOM_LABEL_KEY_0 = 'CUSTOM_LABEL_KEY_0';
  
  public const KEY_CUSTOM_LABEL_KEY_1 = 'CUSTOM_LABEL_KEY_1';
  
  public const KEY_CUSTOM_LABEL_KEY_2 = 'CUSTOM_LABEL_KEY_2';
  
  public const KEY_CUSTOM_LABEL_KEY_3 = 'CUSTOM_LABEL_KEY_3';
  
  public const KEY_CUSTOM_LABEL_KEY_4 = 'CUSTOM_LABEL_KEY_4';
  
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


class_alias(CustomLabel::class, 'Google_Service_DisplayVideo_CustomLabel');
