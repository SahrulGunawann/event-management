<?php


namespace Google\Service\ShoppingContent;

class OrderreturnsCreateOrderReturnRequest extends \Google\Collection
{
  protected $collection_key = 'lineItems';
  protected $lineItemsType = OrderreturnsLineItem::class;
  protected $lineItemsDataType = 'array';
  
  public $operationId;
  
  public $orderId;
  
  public $returnMethodType;

  
  public function setLineItems($lineItems)
  {
    $this->lineItems = $lineItems;
  }
  
  public function getLineItems()
  {
    return $this->lineItems;
  }
  
  public function setOperationId($operationId)
  {
    $this->operationId = $operationId;
  }
  
  public function getOperationId()
  {
    return $this->operationId;
  }
  
  public function setOrderId($orderId)
  {
    $this->orderId = $orderId;
  }
  
  public function getOrderId()
  {
    return $this->orderId;
  }
  
  public function setReturnMethodType($returnMethodType)
  {
    $this->returnMethodType = $returnMethodType;
  }
  
  public function getReturnMethodType()
  {
    return $this->returnMethodType;
  }
}


class_alias(OrderreturnsCreateOrderReturnRequest::class, 'Google_Service_ShoppingContent_OrderreturnsCreateOrderReturnRequest');
