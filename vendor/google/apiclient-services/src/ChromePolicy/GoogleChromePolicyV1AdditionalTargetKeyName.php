<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyV1AdditionalTargetKeyName extends \Google\Model
{
  
  public $key;
  
  public $keyDescription;

  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setKeyDescription($keyDescription)
  {
    $this->keyDescription = $keyDescription;
  }
  
  public function getKeyDescription()
  {
    return $this->keyDescription;
  }
}


class_alias(GoogleChromePolicyV1AdditionalTargetKeyName::class, 'Google_Service_ChromePolicy_GoogleChromePolicyV1AdditionalTargetKeyName');
