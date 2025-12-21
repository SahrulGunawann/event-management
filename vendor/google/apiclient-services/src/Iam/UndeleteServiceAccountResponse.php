<?php


namespace Google\Service\Iam;

class UndeleteServiceAccountResponse extends \Google\Model
{
  protected $restoredAccountType = ServiceAccount::class;
  protected $restoredAccountDataType = '';
  public $restoredAccount;

  
  public function setRestoredAccount(ServiceAccount $restoredAccount)
  {
    $this->restoredAccount = $restoredAccount;
  }
  
  public function getRestoredAccount()
  {
    return $this->restoredAccount;
  }
}


class_alias(UndeleteServiceAccountResponse::class, 'Google_Service_Iam_UndeleteServiceAccountResponse');
