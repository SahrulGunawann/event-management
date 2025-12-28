<?php


namespace Google\Service\Speech;

class SpeechAdaptationInfo extends \Google\Model
{
  
  public $adaptationTimeout;
  
  public $timeoutMessage;

  
  public function setAdaptationTimeout($adaptationTimeout)
  {
    $this->adaptationTimeout = $adaptationTimeout;
  }
  
  public function getAdaptationTimeout()
  {
    return $this->adaptationTimeout;
  }
  
  public function setTimeoutMessage($timeoutMessage)
  {
    $this->timeoutMessage = $timeoutMessage;
  }
  
  public function getTimeoutMessage()
  {
    return $this->timeoutMessage;
  }
}


class_alias(SpeechAdaptationInfo::class, 'Google_Service_Speech_SpeechAdaptationInfo');
