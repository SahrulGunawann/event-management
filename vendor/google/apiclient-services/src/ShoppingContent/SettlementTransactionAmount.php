<?php


namespace Google\Service\ShoppingContent;

class SettlementTransactionAmount extends \Google\Model
{
  protected $commissionType = SettlementTransactionAmountCommission::class;
  protected $commissionDataType = '';
  
  public $description;
  protected $transactionAmountType = Price::class;
  protected $transactionAmountDataType = '';
  
  public $type;

  
  public function setCommission(SettlementTransactionAmountCommission $commission)
  {
    $this->commission = $commission;
  }
  
  public function getCommission()
  {
    return $this->commission;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setTransactionAmount(Price $transactionAmount)
  {
    $this->transactionAmount = $transactionAmount;
  }
  
  public function getTransactionAmount()
  {
    return $this->transactionAmount;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(SettlementTransactionAmount::class, 'Google_Service_ShoppingContent_SettlementTransactionAmount');
