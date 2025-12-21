<?php


namespace Google\Service\ShoppingContent;

class OrderRefund extends \Google\Model
{
  
  public $actor;
  protected $amountType = Price::class;
  protected $amountDataType = '';
  
  public $creationDate;
  
  public $reason;
  
  public $reasonText;

  
  public function setActor($actor)
  {
    $this->actor = $actor;
  }
  
  public function getActor()
  {
    return $this->actor;
  }
  
  public function setAmount(Price $amount)
  {
    $this->amount = $amount;
  }
  
  public function getAmount()
  {
    return $this->amount;
  }
  
  public function setCreationDate($creationDate)
  {
    $this->creationDate = $creationDate;
  }
  
  public function getCreationDate()
  {
    return $this->creationDate;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
  
  public function setReasonText($reasonText)
  {
    $this->reasonText = $reasonText;
  }
  
  public function getReasonText()
  {
    return $this->reasonText;
  }
}


class_alias(OrderRefund::class, 'Google_Service_ShoppingContent_OrderRefund');
