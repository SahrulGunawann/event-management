<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1CountChromeDevicesThatNeedAttentionResponse extends \Google\Model
{
  
  public $noRecentPolicySyncCount;
  
  public $noRecentUserActivityCount;
  
  public $osVersionNotCompliantCount;
  
  public $pendingUpdate;
  
  public $unsupportedPolicyCount;

  
  public function setNoRecentPolicySyncCount($noRecentPolicySyncCount)
  {
    $this->noRecentPolicySyncCount = $noRecentPolicySyncCount;
  }
  
  public function getNoRecentPolicySyncCount()
  {
    return $this->noRecentPolicySyncCount;
  }
  
  public function setNoRecentUserActivityCount($noRecentUserActivityCount)
  {
    $this->noRecentUserActivityCount = $noRecentUserActivityCount;
  }
  
  public function getNoRecentUserActivityCount()
  {
    return $this->noRecentUserActivityCount;
  }
  
  public function setOsVersionNotCompliantCount($osVersionNotCompliantCount)
  {
    $this->osVersionNotCompliantCount = $osVersionNotCompliantCount;
  }
  
  public function getOsVersionNotCompliantCount()
  {
    return $this->osVersionNotCompliantCount;
  }
  
  public function setPendingUpdate($pendingUpdate)
  {
    $this->pendingUpdate = $pendingUpdate;
  }
  
  public function getPendingUpdate()
  {
    return $this->pendingUpdate;
  }
  
  public function setUnsupportedPolicyCount($unsupportedPolicyCount)
  {
    $this->unsupportedPolicyCount = $unsupportedPolicyCount;
  }
  
  public function getUnsupportedPolicyCount()
  {
    return $this->unsupportedPolicyCount;
  }
}


class_alias(GoogleChromeManagementV1CountChromeDevicesThatNeedAttentionResponse::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1CountChromeDevicesThatNeedAttentionResponse');
