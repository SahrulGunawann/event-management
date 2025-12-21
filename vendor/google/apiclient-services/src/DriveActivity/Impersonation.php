<?php


namespace Google\Service\DriveActivity;

class Impersonation extends \Google\Model
{
  protected $impersonatedUserType = User::class;
  protected $impersonatedUserDataType = '';

  
  public function setImpersonatedUser(User $impersonatedUser)
  {
    $this->impersonatedUser = $impersonatedUser;
  }
  
  public function getImpersonatedUser()
  {
    return $this->impersonatedUser;
  }
}


class_alias(Impersonation::class, 'Google_Service_DriveActivity_Impersonation');
