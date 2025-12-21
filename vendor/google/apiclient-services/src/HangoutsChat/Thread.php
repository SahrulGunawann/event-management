<?php


namespace Google\Service\HangoutsChat;

class Thread extends \Google\Model
{
  
  public $name;
  
  public $threadKey;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setThreadKey($threadKey)
  {
    $this->threadKey = $threadKey;
  }
  
  public function getThreadKey()
  {
    return $this->threadKey;
  }
}


class_alias(Thread::class, 'Google_Service_HangoutsChat_Thread');
