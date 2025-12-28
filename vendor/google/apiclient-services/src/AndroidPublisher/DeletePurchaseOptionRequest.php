<?php


namespace Google\Service\AndroidPublisher;

class DeletePurchaseOptionRequest extends \Google\Model
{
  
  public const LATENCY_TOLERANCE_PRODUCT_UPDATE_LATENCY_TOLERANCE_UNSPECIFIED = 'PRODUCT_UPDATE_LATENCY_TOLERANCE_UNSPECIFIED';
  
  public const LATENCY_TOLERANCE_PRODUCT_UPDATE_LATENCY_TOLERANCE_LATENCY_SENSITIVE = 'PRODUCT_UPDATE_LATENCY_TOLERANCE_LATENCY_SENSITIVE';
  
  public const LATENCY_TOLERANCE_PRODUCT_UPDATE_LATENCY_TOLERANCE_LATENCY_TOLERANT = 'PRODUCT_UPDATE_LATENCY_TOLERANCE_LATENCY_TOLERANT';
  
  public $force;
  
  public $latencyTolerance;
  
  public $packageName;
  
  public $productId;
  
  public $purchaseOptionId;

  
  public function setForce($force)
  {
    $this->force = $force;
  }
  
  public function getForce()
  {
    return $this->force;
  }
  
  public function setLatencyTolerance($latencyTolerance)
  {
    $this->latencyTolerance = $latencyTolerance;
  }
  
  public function getLatencyTolerance()
  {
    return $this->latencyTolerance;
  }
  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
  }
  
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
  
  public function setPurchaseOptionId($purchaseOptionId)
  {
    $this->purchaseOptionId = $purchaseOptionId;
  }
  
  public function getPurchaseOptionId()
  {
    return $this->purchaseOptionId;
  }
}


class_alias(DeletePurchaseOptionRequest::class, 'Google_Service_AndroidPublisher_DeletePurchaseOptionRequest');
