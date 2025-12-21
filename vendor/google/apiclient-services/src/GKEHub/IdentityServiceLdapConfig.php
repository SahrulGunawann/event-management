<?php


namespace Google\Service\GKEHub;

class IdentityServiceLdapConfig extends \Google\Model
{
  protected $groupType = IdentityServiceGroupConfig::class;
  protected $groupDataType = '';
  protected $serverType = IdentityServiceServerConfig::class;
  protected $serverDataType = '';
  protected $serviceAccountType = IdentityServiceServiceAccountConfig::class;
  protected $serviceAccountDataType = '';
  protected $userType = IdentityServiceUserConfig::class;
  protected $userDataType = '';

  
  public function setGroup(IdentityServiceGroupConfig $group)
  {
    $this->group = $group;
  }
  
  public function getGroup()
  {
    return $this->group;
  }
  
  public function setServer(IdentityServiceServerConfig $server)
  {
    $this->server = $server;
  }
  
  public function getServer()
  {
    return $this->server;
  }
  
  public function setServiceAccount(IdentityServiceServiceAccountConfig $serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setUser(IdentityServiceUserConfig $user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
  }
}


class_alias(IdentityServiceLdapConfig::class, 'Google_Service_GKEHub_IdentityServiceLdapConfig');
