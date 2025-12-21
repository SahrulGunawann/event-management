<?php


namespace Google\Service\Compute;

class RouterMd5AuthenticationKey extends \Google\Model
{
  
  public $key;
  
  public $name;

  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(RouterMd5AuthenticationKey::class, 'Google_Service_Compute_RouterMd5AuthenticationKey');
