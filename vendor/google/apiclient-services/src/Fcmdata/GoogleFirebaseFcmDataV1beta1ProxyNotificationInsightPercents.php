<?php


namespace Google\Service\Fcmdata;

class GoogleFirebaseFcmDataV1beta1ProxyNotificationInsightPercents extends \Google\Model
{
  
  public $failed;
  
  public $proxied;
  
  public $skippedNotThrottled;
  
  public $skippedOptedOut;
  
  public $skippedUnconfigured;
  
  public $skippedUnsupported;

  
  public function setFailed($failed)
  {
    $this->failed = $failed;
  }
  
  public function getFailed()
  {
    return $this->failed;
  }
  
  public function setProxied($proxied)
  {
    $this->proxied = $proxied;
  }
  
  public function getProxied()
  {
    return $this->proxied;
  }
  
  public function setSkippedNotThrottled($skippedNotThrottled)
  {
    $this->skippedNotThrottled = $skippedNotThrottled;
  }
  
  public function getSkippedNotThrottled()
  {
    return $this->skippedNotThrottled;
  }
  
  public function setSkippedOptedOut($skippedOptedOut)
  {
    $this->skippedOptedOut = $skippedOptedOut;
  }
  
  public function getSkippedOptedOut()
  {
    return $this->skippedOptedOut;
  }
  
  public function setSkippedUnconfigured($skippedUnconfigured)
  {
    $this->skippedUnconfigured = $skippedUnconfigured;
  }
  
  public function getSkippedUnconfigured()
  {
    return $this->skippedUnconfigured;
  }
  
  public function setSkippedUnsupported($skippedUnsupported)
  {
    $this->skippedUnsupported = $skippedUnsupported;
  }
  
  public function getSkippedUnsupported()
  {
    return $this->skippedUnsupported;
  }
}


class_alias(GoogleFirebaseFcmDataV1beta1ProxyNotificationInsightPercents::class, 'Google_Service_Fcmdata_GoogleFirebaseFcmDataV1beta1ProxyNotificationInsightPercents');
