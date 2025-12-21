<?php


namespace Google\Service\ServiceConsumerManagement;

class V1GenerateServiceAccountResponse extends \Google\Model
{
  protected $accountType = V1ServiceAccount::class;
  protected $accountDataType = '';

  
  public function setAccount(V1ServiceAccount $account)
  {
    $this->account = $account;
  }
  
  public function getAccount()
  {
    return $this->account;
  }
}


class_alias(V1GenerateServiceAccountResponse::class, 'Google_Service_ServiceConsumerManagement_V1GenerateServiceAccountResponse');
