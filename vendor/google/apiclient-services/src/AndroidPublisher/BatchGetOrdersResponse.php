<?php


namespace Google\Service\AndroidPublisher;

class BatchGetOrdersResponse extends \Google\Collection
{
  protected $collection_key = 'orders';
  protected $ordersType = Order::class;
  protected $ordersDataType = 'array';

  
  public function setOrders($orders)
  {
    $this->orders = $orders;
  }
  
  public function getOrders()
  {
    return $this->orders;
  }
}


class_alias(BatchGetOrdersResponse::class, 'Google_Service_AndroidPublisher_BatchGetOrdersResponse');
