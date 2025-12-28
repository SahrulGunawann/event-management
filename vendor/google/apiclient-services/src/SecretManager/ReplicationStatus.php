<?php


namespace Google\Service\SecretManager;

class ReplicationStatus extends \Google\Model
{
  protected $automaticType = AutomaticStatus::class;
  protected $automaticDataType = '';
  protected $userManagedType = UserManagedStatus::class;
  protected $userManagedDataType = '';

  
  public function setAutomatic(AutomaticStatus $automatic)
  {
    $this->automatic = $automatic;
  }
  
  public function getAutomatic()
  {
    return $this->automatic;
  }
  
  public function setUserManaged(UserManagedStatus $userManaged)
  {
    $this->userManaged = $userManaged;
  }
  
  public function getUserManaged()
  {
    return $this->userManaged;
  }
}


class_alias(ReplicationStatus::class, 'Google_Service_SecretManager_ReplicationStatus');
