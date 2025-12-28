<?php


namespace Google\Service\DriveActivity;

class User extends \Google\Model
{
  protected $deletedUserType = DeletedUser::class;
  protected $deletedUserDataType = '';
  protected $knownUserType = KnownUser::class;
  protected $knownUserDataType = '';
  protected $unknownUserType = UnknownUser::class;
  protected $unknownUserDataType = '';

  
  public function setDeletedUser(DeletedUser $deletedUser)
  {
    $this->deletedUser = $deletedUser;
  }
  
  public function getDeletedUser()
  {
    return $this->deletedUser;
  }
  
  public function setKnownUser(KnownUser $knownUser)
  {
    $this->knownUser = $knownUser;
  }
  
  public function getKnownUser()
  {
    return $this->knownUser;
  }
  
  public function setUnknownUser(UnknownUser $unknownUser)
  {
    $this->unknownUser = $unknownUser;
  }
  
  public function getUnknownUser()
  {
    return $this->unknownUser;
  }
}


class_alias(User::class, 'Google_Service_DriveActivity_User');
