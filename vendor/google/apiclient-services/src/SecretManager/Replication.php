<?php


namespace Google\Service\SecretManager;

class Replication extends \Google\Model
{
  protected $automaticType = Automatic::class;
  protected $automaticDataType = '';
  protected $userManagedType = UserManaged::class;
  protected $userManagedDataType = '';

  
  public function setAutomatic(Automatic $automatic)
  {
    $this->automatic = $automatic;
  }
  
  public function getAutomatic()
  {
    return $this->automatic;
  }
  
  public function setUserManaged(UserManaged $userManaged)
  {
    $this->userManaged = $userManaged;
  }
  
  public function getUserManaged()
  {
    return $this->userManaged;
  }
}


class_alias(Replication::class, 'Google_Service_SecretManager_Replication');
