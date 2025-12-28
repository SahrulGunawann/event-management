<?php


namespace Google\Service\Dataflow;

class StreamingOperationalLimits extends \Google\Model
{
  
  public $maxBagElementBytes;
  
  public $maxGlobalDataBytes;
  
  public $maxKeyBytes;
  
  public $maxProductionOutputBytes;
  
  public $maxSortedListElementBytes;
  
  public $maxSourceStateBytes;
  
  public $maxTagBytes;
  
  public $maxValueBytes;

  
  public function setMaxBagElementBytes($maxBagElementBytes)
  {
    $this->maxBagElementBytes = $maxBagElementBytes;
  }
  
  public function getMaxBagElementBytes()
  {
    return $this->maxBagElementBytes;
  }
  
  public function setMaxGlobalDataBytes($maxGlobalDataBytes)
  {
    $this->maxGlobalDataBytes = $maxGlobalDataBytes;
  }
  
  public function getMaxGlobalDataBytes()
  {
    return $this->maxGlobalDataBytes;
  }
  
  public function setMaxKeyBytes($maxKeyBytes)
  {
    $this->maxKeyBytes = $maxKeyBytes;
  }
  
  public function getMaxKeyBytes()
  {
    return $this->maxKeyBytes;
  }
  
  public function setMaxProductionOutputBytes($maxProductionOutputBytes)
  {
    $this->maxProductionOutputBytes = $maxProductionOutputBytes;
  }
  
  public function getMaxProductionOutputBytes()
  {
    return $this->maxProductionOutputBytes;
  }
  
  public function setMaxSortedListElementBytes($maxSortedListElementBytes)
  {
    $this->maxSortedListElementBytes = $maxSortedListElementBytes;
  }
  
  public function getMaxSortedListElementBytes()
  {
    return $this->maxSortedListElementBytes;
  }
  
  public function setMaxSourceStateBytes($maxSourceStateBytes)
  {
    $this->maxSourceStateBytes = $maxSourceStateBytes;
  }
  
  public function getMaxSourceStateBytes()
  {
    return $this->maxSourceStateBytes;
  }
  
  public function setMaxTagBytes($maxTagBytes)
  {
    $this->maxTagBytes = $maxTagBytes;
  }
  
  public function getMaxTagBytes()
  {
    return $this->maxTagBytes;
  }
  
  public function setMaxValueBytes($maxValueBytes)
  {
    $this->maxValueBytes = $maxValueBytes;
  }
  
  public function getMaxValueBytes()
  {
    return $this->maxValueBytes;
  }
}


class_alias(StreamingOperationalLimits::class, 'Google_Service_Dataflow_StreamingOperationalLimits');
