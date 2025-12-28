<?php


namespace Google\Service\Vault;

class RemoveMatterPermissionsRequest extends \Google\Model
{
  
  public $accountId;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
}


class_alias(RemoveMatterPermissionsRequest::class, 'Google_Service_Vault_RemoveMatterPermissionsRequest');
