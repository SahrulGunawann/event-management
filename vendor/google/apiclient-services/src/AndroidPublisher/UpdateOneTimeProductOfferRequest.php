<?php


namespace Google\Service\AndroidPublisher;

class UpdateOneTimeProductOfferRequest extends \Google\Model
{
  
  public const LATENCY_TOLERANCE_PRODUCT_UPDATE_LATENCY_TOLERANCE_UNSPECIFIED = 'PRODUCT_UPDATE_LATENCY_TOLERANCE_UNSPECIFIED';
  
  public const LATENCY_TOLERANCE_PRODUCT_UPDATE_LATENCY_TOLERANCE_LATENCY_SENSITIVE = 'PRODUCT_UPDATE_LATENCY_TOLERANCE_LATENCY_SENSITIVE';
  
  public const LATENCY_TOLERANCE_PRODUCT_UPDATE_LATENCY_TOLERANCE_LATENCY_TOLERANT = 'PRODUCT_UPDATE_LATENCY_TOLERANCE_LATENCY_TOLERANT';
  
  public $allowMissing;
  
  public $latencyTolerance;
  protected $oneTimeProductOfferType = OneTimeProductOffer::class;
  protected $oneTimeProductOfferDataType = '';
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
  
  public function setOneTimeProductOffer(OneTimeProductOffer $oneTimeProductOffer)
  {
    $this->oneTimeProductOffer = $oneTimeProductOffer;
  }
  
  public function getOneTimeProductOffer()
  {
    return $this->oneTimeProductOffer;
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


class_alias(UpdateOneTimeProductOfferRequest::class, 'Google_Service_AndroidPublisher_UpdateOneTimeProductOfferRequest');
