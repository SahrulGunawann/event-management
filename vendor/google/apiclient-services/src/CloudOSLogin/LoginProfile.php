<?php


namespace Google\Service\CloudOSLogin;

class LoginProfile extends \Google\Collection
{
  protected $collection_key = 'posixAccounts';
  
  public $name;
  protected $posixAccountsType = PosixAccount::class;
  protected $posixAccountsDataType = 'array';
  protected $sshPublicKeysType = SshPublicKey::class;
  protected $sshPublicKeysDataType = 'map';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPosixAccounts($posixAccounts)
  {
    $this->posixAccounts = $posixAccounts;
  }
  
  public function getPosixAccounts()
  {
    return $this->posixAccounts;
  }
  
  public function setSshPublicKeys($sshPublicKeys)
  {
    $this->sshPublicKeys = $sshPublicKeys;
  }
  
  public function getSshPublicKeys()
  {
    return $this->sshPublicKeys;
  }
}


class_alias(LoginProfile::class, 'Google_Service_CloudOSLogin_LoginProfile');
