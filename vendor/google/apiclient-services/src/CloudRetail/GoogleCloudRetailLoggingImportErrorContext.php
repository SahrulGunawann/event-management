<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailLoggingImportErrorContext extends \Google\Model
{
  
  public $catalogItem;
  
  public $gcsPath;
  
  public $lineNumber;
  
  public $operationName;
  
  public $product;
  
  public $userEvent;

  
  public function setCatalogItem($catalogItem)
  {
    $this->catalogItem = $catalogItem;
  }
  
  public function getCatalogItem()
  {
    return $this->catalogItem;
  }
  
  public function setGcsPath($gcsPath)
  {
    $this->gcsPath = $gcsPath;
  }
  
  public function getGcsPath()
  {
    return $this->gcsPath;
  }
  
  public function setLineNumber($lineNumber)
  {
    $this->lineNumber = $lineNumber;
  }
  
  public function getLineNumber()
  {
    return $this->lineNumber;
  }
  
  public function setOperationName($operationName)
  {
    $this->operationName = $operationName;
  }
  
  public function getOperationName()
  {
    return $this->operationName;
  }
  
  public function setProduct($product)
  {
    $this->product = $product;
  }
  
  public function getProduct()
  {
    return $this->product;
  }
  
  public function setUserEvent($userEvent)
  {
    $this->userEvent = $userEvent;
  }
  
  public function getUserEvent()
  {
    return $this->userEvent;
  }
}


class_alias(GoogleCloudRetailLoggingImportErrorContext::class, 'Google_Service_CloudRetail_GoogleCloudRetailLoggingImportErrorContext');
