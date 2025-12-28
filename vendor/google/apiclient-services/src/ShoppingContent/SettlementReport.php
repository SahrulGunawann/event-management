<?php


namespace Google\Service\ShoppingContent;

class SettlementReport extends \Google\Collection
{
  protected $collection_key = 'transferIds';
  
  public $endDate;
  
  public $kind;
  protected $previousBalanceType = Price::class;
  protected $previousBalanceDataType = '';
  
  public $settlementId;
  
  public $startDate;
  protected $transferAmountType = Price::class;
  protected $transferAmountDataType = '';
  
  public $transferDate;
  
  public $transferIds;

  
  public function setEndDate($endDate)
  {
    $this->endDate = $endDate;
  }
  
  public function getEndDate()
  {
    return $this->endDate;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPreviousBalance(Price $previousBalance)
  {
    $this->previousBalance = $previousBalance;
  }
  
  public function getPreviousBalance()
  {
    return $this->previousBalance;
  }
  
  public function setSettlementId($settlementId)
  {
    $this->settlementId = $settlementId;
  }
  
  public function getSettlementId()
  {
    return $this->settlementId;
  }
  
  public function setStartDate($startDate)
  {
    $this->startDate = $startDate;
  }
  
  public function getStartDate()
  {
    return $this->startDate;
  }
  
  public function setTransferAmount(Price $transferAmount)
  {
    $this->transferAmount = $transferAmount;
  }
  
  public function getTransferAmount()
  {
    return $this->transferAmount;
  }
  
  public function setTransferDate($transferDate)
  {
    $this->transferDate = $transferDate;
  }
  
  public function getTransferDate()
  {
    return $this->transferDate;
  }
  
  public function setTransferIds($transferIds)
  {
    $this->transferIds = $transferIds;
  }
  
  public function getTransferIds()
  {
    return $this->transferIds;
  }
}


class_alias(SettlementReport::class, 'Google_Service_ShoppingContent_SettlementReport');
