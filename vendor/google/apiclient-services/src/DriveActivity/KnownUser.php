<?php


namespace Google\Service\DriveActivity;

class KnownUser extends \Google\Model
{
  
  public $isCurrentUser;
  
  public $personName;

  
  public function setIsCurrentUser($isCurrentUser)
  {
    $this->isCurrentUser = $isCurrentUser;
  }
  
  public function getIsCurrentUser()
  {
    return $this->isCurrentUser;
  }
  
  public function setPersonName($personName)
  {
    $this->personName = $personName;
  }
  
  public function getPersonName()
  {
    return $this->personName;
  }
}


class_alias(KnownUser::class, 'Google_Service_DriveActivity_KnownUser');
