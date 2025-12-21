<?php


namespace Google\Service\Iam;

class CreateServiceAccountRequest extends \Google\Model
{
  
  public $accountId;
  protected $serviceAccountType = ServiceAccount::class;
  protected $serviceAccountDataType = '';
  public $serviceAccount;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setServiceAccount(ServiceAccount $serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
}


class_alias(CreateServiceAccountRequest::class, 'Google_Service_Iam_CreateServiceAccountRequest');
