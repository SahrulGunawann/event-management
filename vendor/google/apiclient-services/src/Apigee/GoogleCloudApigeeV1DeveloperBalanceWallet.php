<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1DeveloperBalanceWallet extends \Google\Model
{
  protected $balanceType = GoogleTypeMoney::class;
  protected $balanceDataType = '';
  
  public $lastCreditTime;

  
  public function setBalance(GoogleTypeMoney $balance)
  {
    $this->balance = $balance;
  }
  
  public function getBalance()
  {
    return $this->balance;
  }
  
  public function setLastCreditTime($lastCreditTime)
  {
    $this->lastCreditTime = $lastCreditTime;
  }
  
  public function getLastCreditTime()
  {
    return $this->lastCreditTime;
  }
}


class_alias(GoogleCloudApigeeV1DeveloperBalanceWallet::class, 'Google_Service_Apigee_GoogleCloudApigeeV1DeveloperBalanceWallet');
