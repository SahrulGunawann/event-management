<?php


namespace Google\Service\CloudShell;

class AddPublicKeyRequest extends \Google\Model
{
  
  public $key;

  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
}


class_alias(AddPublicKeyRequest::class, 'Google_Service_CloudShell_AddPublicKeyRequest');
