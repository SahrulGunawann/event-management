<?php


namespace Google\Service\ShoppingContent;

class OrdersShipLineItemsRequest extends \Google\Collection
{
  protected $collection_key = 'shipmentInfos';
  protected $lineItemsType = OrderShipmentLineItemShipment::class;
  protected $lineItemsDataType = 'array';
  
  public $operationId;
  
  public $shipmentGroupId;
  protected $shipmentInfosType = OrdersCustomBatchRequestEntryShipLineItemsShipmentInfo::class;
  protected $shipmentInfosDataType = 'array';

  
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
  
  public function setShipmentGroupId($shipmentGroupId)
  {
    $this->shipmentGroupId = $shipmentGroupId;
  }
  
  public function getShipmentGroupId()
  {
    return $this->shipmentGroupId;
  }
  
  public function setShipmentInfos($shipmentInfos)
  {
    $this->shipmentInfos = $shipmentInfos;
  }
  
  public function getShipmentInfos()
  {
    return $this->shipmentInfos;
  }
}


class_alias(OrdersShipLineItemsRequest::class, 'Google_Service_ShoppingContent_OrdersShipLineItemsRequest');
