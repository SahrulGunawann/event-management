<?php


namespace Google\Service\ShoppingContent;

class OrdersGetByMerchantOrderIdResponse extends \Google\Model
{
  
  public $kind;
  protected $orderType = Order::class;
  protected $orderDataType = '';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setOrder(Order $order)
  {
    $this->order = $order;
  }
  
  public function getOrder()
  {
    return $this->order;
  }
}


class_alias(OrdersGetByMerchantOrderIdResponse::class, 'Google_Service_ShoppingContent_OrdersGetByMerchantOrderIdResponse');
