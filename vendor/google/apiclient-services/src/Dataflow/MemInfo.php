<?php


namespace Google\Service\Dataflow;

class MemInfo extends \Google\Model
{
  
  public $currentLimitBytes;
  
  public $currentOoms;
  
  public $currentRssBytes;
  
  public $timestamp;
  
  public $totalGbMs;

  
  public function setCurrentLimitBytes($currentLimitBytes)
  {
    $this->currentLimitBytes = $currentLimitBytes;
  }
  
  public function getCurrentLimitBytes()
  {
    return $this->currentLimitBytes;
  }
  
  public function setCurrentOoms($currentOoms)
  {
    $this->currentOoms = $currentOoms;
  }
  
  public function getCurrentOoms()
  {
    return $this->currentOoms;
  }
  
  public function setCurrentRssBytes($currentRssBytes)
  {
    $this->currentRssBytes = $currentRssBytes;
  }
  
  public function getCurrentRssBytes()
  {
    return $this->currentRssBytes;
  }
  
  public function setTimestamp($timestamp)
  {
    $this->timestamp = $timestamp;
  }
  
  public function getTimestamp()
  {
    return $this->timestamp;
  }
  
  public function setTotalGbMs($totalGbMs)
  {
    $this->totalGbMs = $totalGbMs;
  }
  
  public function getTotalGbMs()
  {
    return $this->totalGbMs;
  }
}


class_alias(MemInfo::class, 'Google_Service_Dataflow_MemInfo');
