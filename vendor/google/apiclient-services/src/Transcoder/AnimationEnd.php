<?php


namespace Google\Service\Transcoder;

class AnimationEnd extends \Google\Model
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


class_alias(AnimationEnd::class, 'Google_Service_Transcoder_AnimationEnd');
