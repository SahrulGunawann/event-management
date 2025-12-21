<?php


namespace Google\Service\ShoppingContent;

class OrderTrackingSignalShipmentLineItemMapping extends \Google\Model
{
  
  public $lineItemId;
  
  public $quantity;
  
  public $shipmentId;

  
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
  
  public function setShipmentId($shipmentId)
  {
    $this->shipmentId = $shipmentId;
  }
  
  public function getShipmentId()
  {
    return $this->shipmentId;
  }
}


class_alias(OrderTrackingSignalShipmentLineItemMapping::class, 'Google_Service_ShoppingContent_OrderTrackingSignalShipmentLineItemMapping');
