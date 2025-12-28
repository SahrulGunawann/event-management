<?php


namespace Google\Service\Compute;

class SignedUrlKey extends \Google\Model
{
  
  public $keyName;
  
  public $keyValue;

  
  public function setKeyName($keyName)
  {
    $this->keyName = $keyName;
  }
  
  public function getKeyName()
  {
    return $this->keyName;
  }
  
  public function setKeyValue($keyValue)
  {
    $this->keyValue = $keyValue;
  }
  
  public function getKeyValue()
  {
    return $this->keyValue;
  }
}


class_alias(SignedUrlKey::class, 'Google_Service_Compute_SignedUrlKey');
