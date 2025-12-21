<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ErrorsQuotaErrorDetails extends \Google\Model
{
  
  public const RATE_SCOPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const RATE_SCOPE_UNKNOWN = 'UNKNOWN';
  
  public const RATE_SCOPE_ACCOUNT = 'ACCOUNT';
  
  public const RATE_SCOPE_DEVELOPER = 'DEVELOPER';
  
  public $rateName;
  
  public $rateScope;
  
  public $retryDelay;

  
  public function setRateName($rateName)
  {
    $this->rateName = $rateName;
  }
  
  public function getRateName()
  {
    return $this->rateName;
  }
  
  public function setRateScope($rateScope)
  {
    $this->rateScope = $rateScope;
  }
  
  public function getRateScope()
  {
    return $this->rateScope;
  }
  
  public function setRetryDelay($retryDelay)
  {
    $this->retryDelay = $retryDelay;
  }
  
  public function getRetryDelay()
  {
    return $this->retryDelay;
  }
}


class_alias(GoogleAdsSearchads360V0ErrorsQuotaErrorDetails::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ErrorsQuotaErrorDetails');
