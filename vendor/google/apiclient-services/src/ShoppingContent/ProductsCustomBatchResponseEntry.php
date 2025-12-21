<?php


namespace Google\Service\ShoppingContent;

class ProductsCustomBatchResponseEntry extends \Google\Model
{
  
  public $batchId;
  protected $errorsType = Errors::class;
  protected $errorsDataType = '';
  
  public $kind;
  protected $productType = Product::class;
  protected $productDataType = '';

  
  public function setBatchId($batchId)
  {
    $this->batchId = $batchId;
  }
  
  public function getBatchId()
  {
    return $this->batchId;
  }
  
  public function setErrors(Errors $errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setProduct(Product $product)
  {
    $this->product = $product;
  }
  
  public function getProduct()
  {
    return $this->product;
  }
}


class_alias(ProductsCustomBatchResponseEntry::class, 'Google_Service_ShoppingContent_ProductsCustomBatchResponseEntry');
