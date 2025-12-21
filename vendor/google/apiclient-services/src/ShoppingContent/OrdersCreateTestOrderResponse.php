<?php


namespace Google\Service\ShoppingContent;

class OrdersCreateTestOrderResponse extends \Google\Model
{
  
  public $kind;
  
  public $orderId;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setOrderId($orderId)
  {
    $this->orderId = $orderId;
  }
  
  public function getOrderId()
  {
    return $this->orderId;
  }
}


class_alias(OrdersCreateTestOrderResponse::class, 'Google_Service_ShoppingContent_OrdersCreateTestOrderResponse');
