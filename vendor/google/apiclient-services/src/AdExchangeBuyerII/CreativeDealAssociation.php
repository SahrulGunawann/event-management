<?php


namespace Google\Service\AdExchangeBuyerII;

class CreativeDealAssociation extends \Google\Model
{
  
  public $accountId;
  
  public $creativeId;
  
  public $dealsId;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setCreativeId($creativeId)
  {
    $this->creativeId = $creativeId;
  }
  
  public function getCreativeId()
  {
    return $this->creativeId;
  }
  
  public function setDealsId($dealsId)
  {
    $this->dealsId = $dealsId;
  }
  
  public function getDealsId()
  {
    return $this->dealsId;
  }
}


class_alias(CreativeDealAssociation::class, 'Google_Service_AdExchangeBuyerII_CreativeDealAssociation');
