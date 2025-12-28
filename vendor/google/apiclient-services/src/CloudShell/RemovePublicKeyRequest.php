<?php


namespace Google\Service\CloudShell;

class RemovePublicKeyRequest extends \Google\Model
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


class_alias(RemovePublicKeyRequest::class, 'Google_Service_CloudShell_RemovePublicKeyRequest');
