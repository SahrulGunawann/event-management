<?php


namespace Google\Service\AnalyticsReporting;

class ProductData extends \Google\Model
{
  public $itemRevenue;
  
  public $productName;
  
  public $productQuantity;
  
  public $productSku;

  public function setItemRevenue($itemRevenue)
  {
    $this->itemRevenue = $itemRevenue;
  }
  public function getItemRevenue()
  {
    return $this->itemRevenue;
  }
  
  public function setProductName($productName)
  {
    $this->productName = $productName;
  }
  
  public function getProductName()
  {
    return $this->productName;
  }
  
  public function setProductQuantity($productQuantity)
  {
    $this->productQuantity = $productQuantity;
  }
  
  public function getProductQuantity()
  {
    return $this->productQuantity;
  }
  
  public function setProductSku($productSku)
  {
    $this->productSku = $productSku;
  }
  
  public function getProductSku()
  {
    return $this->productSku;
  }
}


class_alias(ProductData::class, 'Google_Service_AnalyticsReporting_ProductData');
