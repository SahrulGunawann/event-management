<?php


namespace Google\Service\BigtableAdmin;

class Split extends \Google\Model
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


class_alias(Split::class, 'Google_Service_BigtableAdmin_Split');
