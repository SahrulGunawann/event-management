<?php


namespace Google\Service\Dataflow;

class StreamingScalingReport extends \Google\Model
{
  
  public $activeBundleCount;
  
  public $activeThreadCount;
  
  public $maximumBundleCount;
  
  public $maximumBytes;
  
  public $maximumBytesCount;
  
  public $maximumThreadCount;
  
  public $outstandingBundleCount;
  
  public $outstandingBytes;
  
  public $outstandingBytesCount;

  
  public function setActiveBundleCount($activeBundleCount)
  {
    $this->activeBundleCount = $activeBundleCount;
  }
  
  public function getActiveBundleCount()
  {
    return $this->activeBundleCount;
  }
  
  public function setActiveThreadCount($activeThreadCount)
  {
    $this->activeThreadCount = $activeThreadCount;
  }
  
  public function getActiveThreadCount()
  {
    return $this->activeThreadCount;
  }
  
  public function setMaximumBundleCount($maximumBundleCount)
  {
    $this->maximumBundleCount = $maximumBundleCount;
  }
  
  public function getMaximumBundleCount()
  {
    return $this->maximumBundleCount;
  }
  
  public function setMaximumBytes($maximumBytes)
  {
    $this->maximumBytes = $maximumBytes;
  }
  
  public function getMaximumBytes()
  {
    return $this->maximumBytes;
  }
  
  public function setMaximumBytesCount($maximumBytesCount)
  {
    $this->maximumBytesCount = $maximumBytesCount;
  }
  
  public function getMaximumBytesCount()
  {
    return $this->maximumBytesCount;
  }
  
  public function setMaximumThreadCount($maximumThreadCount)
  {
    $this->maximumThreadCount = $maximumThreadCount;
  }
  
  public function getMaximumThreadCount()
  {
    return $this->maximumThreadCount;
  }
  
  public function setOutstandingBundleCount($outstandingBundleCount)
  {
    $this->outstandingBundleCount = $outstandingBundleCount;
  }
  
  public function getOutstandingBundleCount()
  {
    return $this->outstandingBundleCount;
  }
  
  public function setOutstandingBytes($outstandingBytes)
  {
    $this->outstandingBytes = $outstandingBytes;
  }
  
  public function getOutstandingBytes()
  {
    return $this->outstandingBytes;
  }
  
  public function setOutstandingBytesCount($outstandingBytesCount)
  {
    $this->outstandingBytesCount = $outstandingBytesCount;
  }
  
  public function getOutstandingBytesCount()
  {
    return $this->outstandingBytesCount;
  }
}


class_alias(StreamingScalingReport::class, 'Google_Service_Dataflow_StreamingScalingReport');
