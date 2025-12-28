<?php


namespace Google\Service\AdExchangeBuyer;

class Buyer extends \Google\Model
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


class_alias(Buyer::class, 'Google_Service_AdExchangeBuyer_Buyer');
