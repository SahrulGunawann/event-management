<?php


namespace Google\Service\ToolResults;

class FailureDetail extends \Google\Model
{
  
  public $crashed;
  
  public $deviceOutOfMemory;
  
  public $failedRoboscript;
  
  public $notInstalled;
  
  public $otherNativeCrash;
  
  public $timedOut;
  
  public $unableToCrawl;

  
  public function setCrashed($crashed)
  {
    $this->crashed = $crashed;
  }
  
  public function getCrashed()
  {
    return $this->crashed;
  }
  
  public function setDeviceOutOfMemory($deviceOutOfMemory)
  {
    $this->deviceOutOfMemory = $deviceOutOfMemory;
  }
  
  public function getDeviceOutOfMemory()
  {
    return $this->deviceOutOfMemory;
  }
  
  public function setFailedRoboscript($failedRoboscript)
  {
    $this->failedRoboscript = $failedRoboscript;
  }
  
  public function getFailedRoboscript()
  {
    return $this->failedRoboscript;
  }
  
  public function setNotInstalled($notInstalled)
  {
    $this->notInstalled = $notInstalled;
  }
  
  public function getNotInstalled()
  {
    return $this->notInstalled;
  }
  
  public function setOtherNativeCrash($otherNativeCrash)
  {
    $this->otherNativeCrash = $otherNativeCrash;
  }
  
  public function getOtherNativeCrash()
  {
    return $this->otherNativeCrash;
  }
  
  public function setTimedOut($timedOut)
  {
    $this->timedOut = $timedOut;
  }
  
  public function getTimedOut()
  {
    return $this->timedOut;
  }
  
  public function setUnableToCrawl($unableToCrawl)
  {
    $this->unableToCrawl = $unableToCrawl;
  }
  
  public function getUnableToCrawl()
  {
    return $this->unableToCrawl;
  }
}


class_alias(FailureDetail::class, 'Google_Service_ToolResults_FailureDetail');
