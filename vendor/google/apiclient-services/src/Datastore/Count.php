<?php


namespace Google\Service\Datastore;

class Count extends \Google\Model
{
  
  public $upTo;

  
  public function setUpTo($upTo)
  {
    $this->upTo = $upTo;
  }
  
  public function getUpTo()
  {
    return $this->upTo;
  }
}


class_alias(Count::class, 'Google_Service_Datastore_Count');
