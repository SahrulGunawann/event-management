<?php


namespace Google\Service\ShoppingContent;

class ProductsCustomBatchRequestEntry extends \Google\Model
{
  
  public $batchId;
  
  public $feedId;
  
  public $merchantId;
  
  public $method;
  protected $productType = Product::class;
  protected $productDataType = '';
  
  public $productId;
  
  public $updateMask;

  
  public function setBatchId($batchId)
  {
    $this->batchId = $batchId;
  }
  
  public function getBatchId()
  {
    return $this->batchId;
  }
  
  public function setFeedId($feedId)
  {
    $this->feedId = $feedId;
  }
  
  public function getFeedId()
  {
    return $this->feedId;
  }
  
  public function setMerchantId($merchantId)
  {
    $this->merchantId = $merchantId;
  }
  
  public function getMerchantId()
  {
    return $this->merchantId;
  }
  
  public function setMethod($method)
  {
    $this->method = $method;
  }
  
  public function getMethod()
  {
    return $this->method;
  }
  
  public function setProduct(Product $product)
  {
    $this->product = $product;
  }
  
  public function getProduct()
  {
    return $this->product;
  }
  
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(ProductsCustomBatchRequestEntry::class, 'Google_Service_ShoppingContent_ProductsCustomBatchRequestEntry');
