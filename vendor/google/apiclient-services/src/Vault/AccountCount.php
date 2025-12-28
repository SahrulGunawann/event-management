<?php


namespace Google\Service\Vault;

class AccountCount extends \Google\Model
{
  protected $accountType = UserInfo::class;
  protected $accountDataType = '';
  
  public $count;

  
  public function setAccount(UserInfo $account)
  {
    $this->account = $account;
  }
  
  public function getAccount()
  {
    return $this->account;
  }
  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
}


class_alias(AccountCount::class, 'Google_Service_Vault_AccountCount');
