<?php


namespace Google\Service\ShoppingContent;

class ProductDeliveryTime extends \Google\Collection
{
  protected $collection_key = 'areaDeliveryTimes';
  protected $areaDeliveryTimesType = ProductDeliveryTimeAreaDeliveryTime::class;
  protected $areaDeliveryTimesDataType = 'array';
  protected $productIdType = ProductId::class;
  protected $productIdDataType = '';

  
  public function setAreaDeliveryTimes($areaDeliveryTimes)
  {
    $this->areaDeliveryTimes = $areaDeliveryTimes;
  }
  
  public function getAreaDeliveryTimes()
  {
    return $this->areaDeliveryTimes;
  }
  
  public function setProductId(ProductId $productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
}


class_alias(ProductDeliveryTime::class, 'Google_Service_ShoppingContent_ProductDeliveryTime');
