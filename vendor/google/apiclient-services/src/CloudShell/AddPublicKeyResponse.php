<?php


namespace Google\Service\CloudShell;

class AddPublicKeyResponse extends \Google\Model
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


class_alias(AddPublicKeyResponse::class, 'Google_Service_CloudShell_AddPublicKeyResponse');
