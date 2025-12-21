<?php


namespace Google\Service\Appengine;

class NetworkUtilization extends \Google\Model
{
  
  public $targetReceivedBytesPerSecond;
  
  public $targetReceivedPacketsPerSecond;
  
  public $targetSentBytesPerSecond;
  
  public $targetSentPacketsPerSecond;

  
  public function setTargetReceivedBytesPerSecond($targetReceivedBytesPerSecond)
  {
    $this->targetReceivedBytesPerSecond = $targetReceivedBytesPerSecond;
  }
  
  public function getTargetReceivedBytesPerSecond()
  {
    return $this->targetReceivedBytesPerSecond;
  }
  
  public function setTargetReceivedPacketsPerSecond($targetReceivedPacketsPerSecond)
  {
    $this->targetReceivedPacketsPerSecond = $targetReceivedPacketsPerSecond;
  }
  
  public function getTargetReceivedPacketsPerSecond()
  {
    return $this->targetReceivedPacketsPerSecond;
  }
  
  public function setTargetSentBytesPerSecond($targetSentBytesPerSecond)
  {
    $this->targetSentBytesPerSecond = $targetSentBytesPerSecond;
  }
  
  public function getTargetSentBytesPerSecond()
  {
    return $this->targetSentBytesPerSecond;
  }
  
  public function setTargetSentPacketsPerSecond($targetSentPacketsPerSecond)
  {
    $this->targetSentPacketsPerSecond = $targetSentPacketsPerSecond;
  }
  
  public function getTargetSentPacketsPerSecond()
  {
    return $this->targetSentPacketsPerSecond;
  }
}


class_alias(NetworkUtilization::class, 'Google_Service_Appengine_NetworkUtilization');
