<?php


namespace Google\Service\AndroidPublisher;

class AllUsers extends \Google\Model
{
  
  public $isAllUsersRequested;

  
  public function setIsAllUsersRequested($isAllUsersRequested)
  {
    $this->isAllUsersRequested = $isAllUsersRequested;
  }
  
  public function getIsAllUsersRequested()
  {
    return $this->isAllUsersRequested;
  }
}


class_alias(AllUsers::class, 'Google_Service_AndroidPublisher_AllUsers');
