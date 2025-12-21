<?php


namespace Google\Service\Transcoder;

class AdBreak extends \Google\Model
{
  
  public $startTimeOffset;

  
  public function setStartTimeOffset($startTimeOffset)
  {
    $this->startTimeOffset = $startTimeOffset;
  }
  
  public function getStartTimeOffset()
  {
    return $this->startTimeOffset;
  }
}


class_alias(AdBreak::class, 'Google_Service_Transcoder_AdBreak');
