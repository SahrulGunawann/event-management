<?php


namespace Google\Service\Firestore;

class Precondition extends \Google\Model
{
  
  public $exists;
  
  public $updateTime;

  
  public function setExists($exists)
  {
    $this->exists = $exists;
  }
  
  public function getExists()
  {
    return $this->exists;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(Precondition::class, 'Google_Service_Firestore_Precondition');
