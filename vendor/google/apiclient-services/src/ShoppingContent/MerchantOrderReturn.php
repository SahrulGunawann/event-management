<?php


namespace Google\Service\ShoppingContent;

class MerchantOrderReturn extends \Google\Collection
{
  protected $collection_key = 'returnShipments';
  
  public $creationDate;
  
  public $merchantOrderId;
  
  public $orderId;
  
  public $orderReturnId;
  protected $returnItemsType = MerchantOrderReturnItem::class;
  protected $returnItemsDataType = 'array';
  protected $returnPricingInfoType = ReturnPricingInfo::class;
  protected $returnPricingInfoDataType = '';
  protected $returnShipmentsType = ReturnShipment::class;
  protected $returnShipmentsDataType = 'array';

  
  public function setCreationDate($creationDate)
  {
    $this->creationDate = $creationDate;
  }
  
  public function getCreationDate()
  {
    return $this->creationDate;
  }
  
  public function setMerchantOrderId($merchantOrderId)
  {
    $this->merchantOrderId = $merchantOrderId;
  }
  
  public function getMerchantOrderId()
  {
    return $this->merchantOrderId;
  }
  
  public function setOrderId($orderId)
  {
    $this->orderId = $orderId;
  }
  
  public function getOrderId()
  {
    return $this->orderId;
  }
  
  public function setOrderReturnId($orderReturnId)
  {
    $this->orderReturnId = $orderReturnId;
  }
  
  public function getOrderReturnId()
  {
    return $this->orderReturnId;
  }
  
  public function setReturnItems($returnItems)
  {
    $this->returnItems = $returnItems;
  }
  
  public function getReturnItems()
  {
    return $this->returnItems;
  }
  
  public function setReturnPricingInfo(ReturnPricingInfo $returnPricingInfo)
  {
    $this->returnPricingInfo = $returnPricingInfo;
  }
  
  public function getReturnPricingInfo()
  {
    return $this->returnPricingInfo;
  }
  
  public function setReturnShipments($returnShipments)
  {
    $this->returnShipments = $returnShipments;
  }
  
  public function getReturnShipments()
  {
    return $this->returnShipments;
  }
}


class_alias(MerchantOrderReturn::class, 'Google_Service_ShoppingContent_MerchantOrderReturn');
