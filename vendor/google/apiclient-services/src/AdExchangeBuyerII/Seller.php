<?php


namespace Google\Service\AdExchangeBuyerII;

class Seller extends \Google\Model
{
  
  public $accountId;
  
  public $subAccountId;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setSubAccountId($subAccountId)
  {
    $this->subAccountId = $subAccountId;
  }
  
  public function getSubAccountId()
  {
    return $this->subAccountId;
  }
}


class_alias(Seller::class, 'Google_Service_AdExchangeBuyerII_Seller');
