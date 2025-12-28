<?php


namespace Google\Service\ShoppingContent;

class ProductDeliveryTimeAreaDeliveryTime extends \Google\Model
{
  protected $deliveryAreaType = DeliveryArea::class;
  protected $deliveryAreaDataType = '';
  protected $deliveryTimeType = ProductDeliveryTimeAreaDeliveryTimeDeliveryTime::class;
  protected $deliveryTimeDataType = '';

  
  public function setDeliveryArea(DeliveryArea $deliveryArea)
  {
    $this->deliveryArea = $deliveryArea;
  }
  
  public function getDeliveryArea()
  {
    return $this->deliveryArea;
  }
  
  public function setDeliveryTime(ProductDeliveryTimeAreaDeliveryTimeDeliveryTime $deliveryTime)
  {
    $this->deliveryTime = $deliveryTime;
  }
  
  public function getDeliveryTime()
  {
    return $this->deliveryTime;
  }
}


class_alias(ProductDeliveryTimeAreaDeliveryTime::class, 'Google_Service_ShoppingContent_ProductDeliveryTimeAreaDeliveryTime');
