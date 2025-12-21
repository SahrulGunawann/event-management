<?php


namespace Google\Service\Compute;

class NotificationEndpointGrpcSettings extends \Google\Model
{
  
  public $authority;
  
  public $endpoint;
  
  public $payloadName;
  protected $resendIntervalType = Duration::class;
  protected $resendIntervalDataType = '';
  
  public $retryDurationSec;

  
  public function setAuthority($authority)
  {
    $this->authority = $authority;
  }
  
  public function getAuthority()
  {
    return $this->authority;
  }
  
  public function setEndpoint($endpoint)
  {
    $this->endpoint = $endpoint;
  }
  
  public function getEndpoint()
  {
    return $this->endpoint;
  }
  
  public function setPayloadName($payloadName)
  {
    $this->payloadName = $payloadName;
  }
  
  public function getPayloadName()
  {
    return $this->payloadName;
  }
  
  public function setResendInterval(Duration $resendInterval)
  {
    $this->resendInterval = $resendInterval;
  }
  
  public function getResendInterval()
  {
    return $this->resendInterval;
  }
  
  public function setRetryDurationSec($retryDurationSec)
  {
    $this->retryDurationSec = $retryDurationSec;
  }
  
  public function getRetryDurationSec()
  {
    return $this->retryDurationSec;
  }
}


class_alias(NotificationEndpointGrpcSettings::class, 'Google_Service_Compute_NotificationEndpointGrpcSettings');
