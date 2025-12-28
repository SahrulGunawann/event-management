<?php


namespace Google\Service\ShoppingContent;

class OrderreturnsReturnItem extends \Google\Model
{
  protected $refundType = OrderreturnsRefundOperation::class;
  protected $refundDataType = '';
  protected $rejectType = OrderreturnsRejectOperation::class;
  protected $rejectDataType = '';
  
  public $returnItemId;

  
  public function setRefund(OrderreturnsRefundOperation $refund)
  {
    $this->refund = $refund;
  }
  
  public function getRefund()
  {
    return $this->refund;
  }
  
  public function setReject(OrderreturnsRejectOperation $reject)
  {
    $this->reject = $reject;
  }
  
  public function getReject()
  {
    return $this->reject;
  }
  
  public function setReturnItemId($returnItemId)
  {
    $this->returnItemId = $returnItemId;
  }
  
  public function getReturnItemId()
  {
    return $this->returnItemId;
  }
}


class_alias(OrderreturnsReturnItem::class, 'Google_Service_ShoppingContent_OrderreturnsReturnItem');
