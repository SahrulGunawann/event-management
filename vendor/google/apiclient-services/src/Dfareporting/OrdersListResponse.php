<?php


namespace Google\Service\Dfareporting;

class OrdersListResponse extends \Google\Collection
{
  protected $collection_key = 'orders';
  
  public $kind;
  
  public $nextPageToken;
  protected $ordersType = Order::class;
  protected $ordersDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setOrders($orders)
  {
    $this->orders = $orders;
  }
  
  public function getOrders()
  {
    return $this->orders;
  }
}


class_alias(OrdersListResponse::class, 'Google_Service_Dfareporting_OrdersListResponse');
