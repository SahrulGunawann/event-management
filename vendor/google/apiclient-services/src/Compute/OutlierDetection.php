<?php


namespace Google\Service\Compute;

class OutlierDetection extends \Google\Model
{
  protected $baseEjectionTimeType = Duration::class;
  protected $baseEjectionTimeDataType = '';
  
  public $consecutiveErrors;
  
  public $consecutiveGatewayFailure;
  
  public $enforcingConsecutiveErrors;
  
  public $enforcingConsecutiveGatewayFailure;
  
  public $enforcingSuccessRate;
  protected $intervalType = Duration::class;
  protected $intervalDataType = '';
  
  public $maxEjectionPercent;
  
  public $successRateMinimumHosts;
  
  public $successRateRequestVolume;
  
  public $successRateStdevFactor;

  
  public function setBaseEjectionTime(Duration $baseEjectionTime)
  {
    $this->baseEjectionTime = $baseEjectionTime;
  }
  
  public function getBaseEjectionTime()
  {
    return $this->baseEjectionTime;
  }
  
  public function setConsecutiveErrors($consecutiveErrors)
  {
    $this->consecutiveErrors = $consecutiveErrors;
  }
  
  public function getConsecutiveErrors()
  {
    return $this->consecutiveErrors;
  }
  
  public function setConsecutiveGatewayFailure($consecutiveGatewayFailure)
  {
    $this->consecutiveGatewayFailure = $consecutiveGatewayFailure;
  }
  
  public function getConsecutiveGatewayFailure()
  {
    return $this->consecutiveGatewayFailure;
  }
  
  public function setEnforcingConsecutiveErrors($enforcingConsecutiveErrors)
  {
    $this->enforcingConsecutiveErrors = $enforcingConsecutiveErrors;
  }
  
  public function getEnforcingConsecutiveErrors()
  {
    return $this->enforcingConsecutiveErrors;
  }
  
  public function setEnforcingConsecutiveGatewayFailure($enforcingConsecutiveGatewayFailure)
  {
    $this->enforcingConsecutiveGatewayFailure = $enforcingConsecutiveGatewayFailure;
  }
  
  public function getEnforcingConsecutiveGatewayFailure()
  {
    return $this->enforcingConsecutiveGatewayFailure;
  }
  
  public function setEnforcingSuccessRate($enforcingSuccessRate)
  {
    $this->enforcingSuccessRate = $enforcingSuccessRate;
  }
  
  public function getEnforcingSuccessRate()
  {
    return $this->enforcingSuccessRate;
  }
  
  public function setInterval(Duration $interval)
  {
    $this->interval = $interval;
  }
  
  public function getInterval()
  {
    return $this->interval;
  }
  
  public function setMaxEjectionPercent($maxEjectionPercent)
  {
    $this->maxEjectionPercent = $maxEjectionPercent;
  }
  
  public function getMaxEjectionPercent()
  {
    return $this->maxEjectionPercent;
  }
  
  public function setSuccessRateMinimumHosts($successRateMinimumHosts)
  {
    $this->successRateMinimumHosts = $successRateMinimumHosts;
  }
  
  public function getSuccessRateMinimumHosts()
  {
    return $this->successRateMinimumHosts;
  }
  
  public function setSuccessRateRequestVolume($successRateRequestVolume)
  {
    $this->successRateRequestVolume = $successRateRequestVolume;
  }
  
  public function getSuccessRateRequestVolume()
  {
    return $this->successRateRequestVolume;
  }
  
  public function setSuccessRateStdevFactor($successRateStdevFactor)
  {
    $this->successRateStdevFactor = $successRateStdevFactor;
  }
  
  public function getSuccessRateStdevFactor()
  {
    return $this->successRateStdevFactor;
  }
}


class_alias(OutlierDetection::class, 'Google_Service_Compute_OutlierDetection');
