<?php


namespace Google\Service\ShoppingContent;

class OrderreturnsRejectOperation extends \Google\Model
{
  
  public $reason;
  
  public $reasonText;

  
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


class_alias(OrderreturnsRejectOperation::class, 'Google_Service_ShoppingContent_OrderreturnsRejectOperation');
