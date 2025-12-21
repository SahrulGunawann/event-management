<?php


namespace Google\Service\Spanner;

class Key extends \Google\Collection
{
  protected $collection_key = 'keyParts';
  
  public $keyParts;

  
  public function setKeyParts($keyParts)
  {
    $this->keyParts = $keyParts;
  }
  
  public function getKeyParts()
  {
    return $this->keyParts;
  }
}


class_alias(Key::class, 'Google_Service_Spanner_Key');
