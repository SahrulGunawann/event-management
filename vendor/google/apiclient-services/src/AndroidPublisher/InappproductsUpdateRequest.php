<?php


namespace Google\Service\AndroidPublisher;

class InappproductsUpdateRequest extends \Google\Model
{
  
  public const LATENCY_TOLERANCE_PRODUCT_UPDATE_LATENCY_TOLERANCE_UNSPECIFIED = 'PRODUCT_UPDATE_LATENCY_TOLERANCE_UNSPECIFIED';
  
  public const LATENCY_TOLERANCE_PRODUCT_UPDATE_LATENCY_TOLERANCE_LATENCY_SENSITIVE = 'PRODUCT_UPDATE_LATENCY_TOLERANCE_LATENCY_SENSITIVE';
  
  public const LATENCY_TOLERANCE_PRODUCT_UPDATE_LATENCY_TOLERANCE_LATENCY_TOLERANT = 'PRODUCT_UPDATE_LATENCY_TOLERANCE_LATENCY_TOLERANT';
  
  public $allowMissing;
  
  public $autoConvertMissingPrices;
  protected $inappproductType = InAppProduct::class;
  protected $inappproductDataType = '';
  
  public $latencyTolerance;
  
  public $packageName;
  
  public $sku;

  
  public function setAllowMissing($allowMissing)
  {
    $this->allowMissing = $allowMissing;
  }
  
  public function getAllowMissing()
  {
    return $this->allowMissing;
  }
  
  public function setAutoConvertMissingPrices($autoConvertMissingPrices)
  {
    $this->autoConvertMissingPrices = $autoConvertMissingPrices;
  }
  
  public function getAutoConvertMissingPrices()
  {
    return $this->autoConvertMissingPrices;
  }
  
  public function setInappproduct(InAppProduct $inappproduct)
  {
    $this->inappproduct = $inappproduct;
  }
  
  public function getInappproduct()
  {
    return $this->inappproduct;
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
  
  public function setSku($sku)
  {
    $this->sku = $sku;
  }
  
  public function getSku()
  {
    return $this->sku;
  }
}


class_alias(InappproductsUpdateRequest::class, 'Google_Service_AndroidPublisher_InappproductsUpdateRequest');
