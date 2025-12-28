<?php


namespace Google\Service\AndroidPublisher;

class UpdateOneTimeProductRequest extends \Google\Model
{
  
  public const LATENCY_TOLERANCE_PRODUCT_UPDATE_LATENCY_TOLERANCE_UNSPECIFIED = 'PRODUCT_UPDATE_LATENCY_TOLERANCE_UNSPECIFIED';
  
  public const LATENCY_TOLERANCE_PRODUCT_UPDATE_LATENCY_TOLERANCE_LATENCY_SENSITIVE = 'PRODUCT_UPDATE_LATENCY_TOLERANCE_LATENCY_SENSITIVE';
  
  public const LATENCY_TOLERANCE_PRODUCT_UPDATE_LATENCY_TOLERANCE_LATENCY_TOLERANT = 'PRODUCT_UPDATE_LATENCY_TOLERANCE_LATENCY_TOLERANT';
  
  public $allowMissing;
  
  public $latencyTolerance;
  protected $oneTimeProductType = OneTimeProduct::class;
  protected $oneTimeProductDataType = '';
  protected $regionsVersionType = RegionsVersion::class;
  protected $regionsVersionDataType = '';
  
  public $updateMask;

  
  public function setAllowMissing($allowMissing)
  {
    $this->allowMissing = $allowMissing;
  }
  
  public function getAllowMissing()
  {
    return $this->allowMissing;
  }
  
  public function setLatencyTolerance($latencyTolerance)
  {
    $this->latencyTolerance = $latencyTolerance;
  }
  
  public function getLatencyTolerance()
  {
    return $this->latencyTolerance;
  }
  
  public function setOneTimeProduct(OneTimeProduct $oneTimeProduct)
  {
    $this->oneTimeProduct = $oneTimeProduct;
  }
  
  public function getOneTimeProduct()
  {
    return $this->oneTimeProduct;
  }
  
  public function setRegionsVersion(RegionsVersion $regionsVersion)
  {
    $this->regionsVersion = $regionsVersion;
  }
  
  public function getRegionsVersion()
  {
    return $this->regionsVersion;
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


class_alias(UpdateOneTimeProductRequest::class, 'Google_Service_AndroidPublisher_UpdateOneTimeProductRequest');
