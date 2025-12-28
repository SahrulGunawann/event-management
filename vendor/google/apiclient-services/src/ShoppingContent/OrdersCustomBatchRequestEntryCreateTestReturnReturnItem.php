<?php


namespace Google\Service\ShoppingContent;

class OrdersCustomBatchRequestEntryCreateTestReturnReturnItem extends \Google\Model
{
  
  public $lineItemId;
  
  public $quantity;

  
  public function setLineItemId($lineItemId)
  {
    $this->lineItemId = $lineItemId;
  }
  
  public function getLineItemId()
  {
    return $this->lineItemId;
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


class_alias(OrdersCustomBatchRequestEntryCreateTestReturnReturnItem::class, 'Google_Service_ShoppingContent_OrdersCustomBatchRequestEntryCreateTestReturnReturnItem');
