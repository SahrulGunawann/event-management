<?php


namespace Google\Service\ShoppingContent;

class OrdersCustomBatchRequestEntryRefundItemItem extends \Google\Model
{
  protected $amountType = MonetaryAmount::class;
  protected $amountDataType = '';
  
  public $fullRefund;
  
  public $lineItemId;
  
  public $productId;
  
  public $quantity;

  
  public function setAmount(MonetaryAmount $amount)
  {
    $this->amount = $amount;
  }
  
  public function getAmount()
  {
    return $this->amount;
  }
  
  public function setFullRefund($fullRefund)
  {
    $this->fullRefund = $fullRefund;
  }
  
  public function getFullRefund()
  {
    return $this->fullRefund;
  }
  
  public function setLineItemId($lineItemId)
  {
    $this->lineItemId = $lineItemId;
  }
  
  public function getLineItemId()
  {
    return $this->lineItemId;
  }
  
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
  
  public function setQuantity($quantity)
  {
    $this->quantity = $quantity;
  }
  
  public function getQuantity()
  {
    return $this->quantity;
  }
}


class_alias(OrdersCustomBatchRequestEntryRefundItemItem::class, 'Google_Service_ShoppingContent_OrdersCustomBatchRequestEntryRefundItemItem');
