<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2Tag extends \Google\Model
{
  
  public $key;
  
  public $namespacedTagValue;
  
  public $value;

  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setNamespacedTagValue($namespacedTagValue)
  {
    $this->namespacedTagValue = $namespacedTagValue;
  }
  
  public function getNamespacedTagValue()
  {
    return $this->namespacedTagValue;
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


class_alias(GooglePrivacyDlpV2Tag::class, 'Google_Service_DLP_GooglePrivacyDlpV2Tag');
