<?php


namespace Google\Service\ShoppingContent;

class OrderLineItemShippingDetails extends \Google\Model
{
  
  public $deliverByDate;
  protected $methodType = OrderLineItemShippingDetailsMethod::class;
  protected $methodDataType = '';
  
  public $pickupPromiseInMinutes;
  
  public $shipByDate;
  
  public $type;

  
  public function setDeliverByDate($deliverByDate)
  {
    $this->deliverByDate = $deliverByDate;
  }
  
  public function getDeliverByDate()
  {
    return $this->deliverByDate;
  }
  
  public function setMethod(OrderLineItemShippingDetailsMethod $method)
  {
    $this->method = $method;
  }
  
  public function getMethod()
  {
    return $this->method;
  }
  
  public function setPickupPromiseInMinutes($pickupPromiseInMinutes)
  {
    $this->pickupPromiseInMinutes = $pickupPromiseInMinutes;
  }
  
  public function getPickupPromiseInMinutes()
  {
    return $this->pickupPromiseInMinutes;
  }
  
  public function setShipByDate($shipByDate)
  {
    $this->shipByDate = $shipByDate;
  }
  
  public function getShipByDate()
  {
    return $this->shipByDate;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(OrderLineItemShippingDetails::class, 'Google_Service_ShoppingContent_OrderLineItemShippingDetails');
