<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1CountDevicesPerReleaseChannelResponse extends \Google\Model
{
  
  public $betaChannelCount;
  
  public $canaryChannelCount;
  
  public $devChannelCount;
  
  public $ltcChannelCount;
  
  public $ltsChannelCount;
  
  public $stableChannelCount;
  
  public $unreportedChannelCount;
  
  public $unsupportedChannelCount;

  
  public function setBetaChannelCount($betaChannelCount)
  {
    $this->betaChannelCount = $betaChannelCount;
  }
  
  public function getBetaChannelCount()
  {
    return $this->betaChannelCount;
  }
  
  public function setCanaryChannelCount($canaryChannelCount)
  {
    $this->canaryChannelCount = $canaryChannelCount;
  }
  
  public function getCanaryChannelCount()
  {
    return $this->canaryChannelCount;
  }
  
  public function setDevChannelCount($devChannelCount)
  {
    $this->devChannelCount = $devChannelCount;
  }
  
  public function getDevChannelCount()
  {
    return $this->devChannelCount;
  }
  
  public function setLtcChannelCount($ltcChannelCount)
  {
    $this->ltcChannelCount = $ltcChannelCount;
  }
  
  public function getLtcChannelCount()
  {
    return $this->ltcChannelCount;
  }
  
  public function setLtsChannelCount($ltsChannelCount)
  {
    $this->ltsChannelCount = $ltsChannelCount;
  }
  
  public function getLtsChannelCount()
  {
    return $this->ltsChannelCount;
  }
  
  public function setStableChannelCount($stableChannelCount)
  {
    $this->stableChannelCount = $stableChannelCount;
  }
  
  public function getStableChannelCount()
  {
    return $this->stableChannelCount;
  }
  
  public function setUnreportedChannelCount($unreportedChannelCount)
  {
    $this->unreportedChannelCount = $unreportedChannelCount;
  }
  
  public function getUnreportedChannelCount()
  {
    return $this->unreportedChannelCount;
  }
  
  public function setUnsupportedChannelCount($unsupportedChannelCount)
  {
    $this->unsupportedChannelCount = $unsupportedChannelCount;
  }
  
  public function getUnsupportedChannelCount()
  {
    return $this->unsupportedChannelCount;
  }
}


class_alias(GoogleChromeManagementV1CountDevicesPerReleaseChannelResponse::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1CountDevicesPerReleaseChannelResponse');
