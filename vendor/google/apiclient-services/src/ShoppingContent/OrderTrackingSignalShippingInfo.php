<?php


namespace Google\Service\ShoppingContent;

class OrderTrackingSignalShippingInfo extends \Google\Model
{
  
  public const SHIPPING_STATUS_SHIPPING_STATE_UNSPECIFIED = 'SHIPPING_STATE_UNSPECIFIED';
  
  public const SHIPPING_STATUS_SHIPPED = 'SHIPPED';
  
  public const SHIPPING_STATUS_DELIVERED = 'DELIVERED';
  protected $actualDeliveryTimeType = DateTime::class;
  protected $actualDeliveryTimeDataType = '';
  
  public $carrierName;
  
  public $carrierServiceName;
  protected $earliestDeliveryPromiseTimeType = DateTime::class;
  protected $earliestDeliveryPromiseTimeDataType = '';
  protected $latestDeliveryPromiseTimeType = DateTime::class;
  protected $latestDeliveryPromiseTimeDataType = '';
  
  public $originPostalCode;
  
  public $originRegionCode;
  
  public $shipmentId;
  protected $shippedTimeType = DateTime::class;
  protected $shippedTimeDataType = '';
  
  public $shippingStatus;
  
  public $trackingId;

  
  public function setActualDeliveryTime(DateTime $actualDeliveryTime)
  {
    $this->actualDeliveryTime = $actualDeliveryTime;
  }
  
  public function getActualDeliveryTime()
  {
    return $this->actualDeliveryTime;
  }
  
  public function setCarrierName($carrierName)
  {
    $this->carrierName = $carrierName;
  }
  
  public function getCarrierName()
  {
    return $this->carrierName;
  }
  
  public function setCarrierServiceName($carrierServiceName)
  {
    $this->carrierServiceName = $carrierServiceName;
  }
  
  public function getCarrierServiceName()
  {
    return $this->carrierServiceName;
  }
  
  public function setEarliestDeliveryPromiseTime(DateTime $earliestDeliveryPromiseTime)
  {
    $this->earliestDeliveryPromiseTime = $earliestDeliveryPromiseTime;
  }
  
  public function getEarliestDeliveryPromiseTime()
  {
    return $this->earliestDeliveryPromiseTime;
  }
  
  public function setLatestDeliveryPromiseTime(DateTime $latestDeliveryPromiseTime)
  {
    $this->latestDeliveryPromiseTime = $latestDeliveryPromiseTime;
  }
  
  public function getLatestDeliveryPromiseTime()
  {
    return $this->latestDeliveryPromiseTime;
  }
  
  public function setOriginPostalCode($originPostalCode)
  {
    $this->originPostalCode = $originPostalCode;
  }
  
  public function getOriginPostalCode()
  {
    return $this->originPostalCode;
  }
  
  public function setOriginRegionCode($originRegionCode)
  {
    $this->originRegionCode = $originRegionCode;
  }
  
  public function getOriginRegionCode()
  {
    return $this->originRegionCode;
  }
  
  public function setShipmentId($shipmentId)
  {
    $this->shipmentId = $shipmentId;
  }
  
  public function getShipmentId()
  {
    return $this->shipmentId;
  }
  
  public function setShippedTime(DateTime $shippedTime)
  {
    $this->shippedTime = $shippedTime;
  }
  
  public function getShippedTime()
  {
    return $this->shippedTime;
  }
  
  public function setShippingStatus($shippingStatus)
  {
    $this->shippingStatus = $shippingStatus;
  }
  
  public function getShippingStatus()
  {
    return $this->shippingStatus;
  }
  
  public function setTrackingId($trackingId)
  {
    $this->trackingId = $trackingId;
  }
  
  public function getTrackingId()
  {
    return $this->trackingId;
  }
}


class_alias(OrderTrackingSignalShippingInfo::class, 'Google_Service_ShoppingContent_OrderTrackingSignalShippingInfo');
