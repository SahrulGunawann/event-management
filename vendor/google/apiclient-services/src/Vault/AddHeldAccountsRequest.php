<?php


namespace Google\Service\Vault;

class AddHeldAccountsRequest extends \Google\Collection
{
  protected $collection_key = 'emails';
  
  public $accountIds;
  
  public $emails;

  
  public function setAccountIds($accountIds)
  {
    $this->accountIds = $accountIds;
  }
  
  public function getAccountIds()
  {
    return $this->accountIds;
  }
  
  public function setEmails($emails)
  {
    $this->emails = $emails;
  }
  
  public function getEmails()
  {
    return $this->emails;
  }
}


class_alias(AddHeldAccountsRequest::class, 'Google_Service_Vault_AddHeldAccountsRequest');
