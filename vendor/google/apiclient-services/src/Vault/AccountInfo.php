<?php


namespace Google\Service\Vault;

class AccountInfo extends \Google\Collection
{
  protected $collection_key = 'emails';
  
  public $emails;

  
  public function setEmails($emails)
  {
    $this->emails = $emails;
  }
  
  public function getEmails()
  {
    return $this->emails;
  }
}


class_alias(AccountInfo::class, 'Google_Service_Vault_AccountInfo');
