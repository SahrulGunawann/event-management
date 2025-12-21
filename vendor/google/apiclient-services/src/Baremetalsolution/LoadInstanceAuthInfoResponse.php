<?php


namespace Google\Service\Baremetalsolution;

class LoadInstanceAuthInfoResponse extends \Google\Collection
{
  protected $collection_key = 'sshKeys';
  protected $sshKeysType = SSHKey::class;
  protected $sshKeysDataType = 'array';
  protected $userAccountsType = UserAccount::class;
  protected $userAccountsDataType = 'map';

  
  public function setSshKeys($sshKeys)
  {
    $this->sshKeys = $sshKeys;
  }
  
  public function getSshKeys()
  {
    return $this->sshKeys;
  }
  
  public function setUserAccounts($userAccounts)
  {
    $this->userAccounts = $userAccounts;
  }
  
  public function getUserAccounts()
  {
    return $this->userAccounts;
  }
}


class_alias(LoadInstanceAuthInfoResponse::class, 'Google_Service_Baremetalsolution_LoadInstanceAuthInfoResponse');
