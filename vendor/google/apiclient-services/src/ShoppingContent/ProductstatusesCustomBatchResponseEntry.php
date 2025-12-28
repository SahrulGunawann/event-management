<?php


namespace Google\Service\ShoppingContent;

class ProductstatusesCustomBatchResponseEntry extends \Google\Model
{
  
  public $batchId;
  protected $errorsType = Errors::class;
  protected $errorsDataType = '';
  
  public $kind;
  protected $productStatusType = ProductStatus::class;
  protected $productStatusDataType = '';

  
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
  
  public function setProductStatus(ProductStatus $productStatus)
  {
    $this->productStatus = $productStatus;
  }
  
  public function getProductStatus()
  {
    return $this->productStatus;
  }
}


class_alias(ProductstatusesCustomBatchResponseEntry::class, 'Google_Service_ShoppingContent_ProductstatusesCustomBatchResponseEntry');
