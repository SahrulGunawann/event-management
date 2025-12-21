<?php


namespace Google\Service\Transcoder;

class AnimationFade extends \Google\Model
{
  
  public const FADE_TYPE_FADE_TYPE_UNSPECIFIED = 'FADE_TYPE_UNSPECIFIED';
  
  public const FADE_TYPE_FADE_IN = 'FADE_IN';
  
  public const FADE_TYPE_FADE_OUT = 'FADE_OUT';
  
  public $endTimeOffset;
  
  public $fadeType;
  
  public $startTimeOffset;
  protected $xyType = NormalizedCoordinate::class;
  protected $xyDataType = '';

  
  public function setEndTimeOffset($endTimeOffset)
  {
    $this->endTimeOffset = $endTimeOffset;
  }
  
  public function getEndTimeOffset()
  {
    return $this->endTimeOffset;
  }
  
  public function setFadeType($fadeType)
  {
    $this->fadeType = $fadeType;
  }
  
  public function getFadeType()
  {
    return $this->fadeType;
  }
  
  public function setStartTimeOffset($startTimeOffset)
  {
    $this->startTimeOffset = $startTimeOffset;
  }
  
  public function getStartTimeOffset()
  {
    return $this->startTimeOffset;
  }
  
  public function setXy(NormalizedCoordinate $xy)
  {
    $this->xy = $xy;
  }
  
  public function getXy()
  {
    return $this->xy;
  }
}


class_alias(AnimationFade::class, 'Google_Service_Transcoder_AnimationFade');
