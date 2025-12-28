<?php


namespace Google\Service\Vault;

class AddHeldAccountResult extends \Google\Model
{
  protected $accountType = HeldAccount::class;
  protected $accountDataType = '';
  protected $statusType = Status::class;
  protected $statusDataType = '';

  
  public function setAccount(HeldAccount $account)
  {
    $this->account = $account;
  }
  
  public function getAccount()
  {
    return $this->account;
  }
  
  public function setStatus(Status $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(AddHeldAccountResult::class, 'Google_Service_Vault_AddHeldAccountResult');
