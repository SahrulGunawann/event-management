<?php


namespace Google\Service\Transcoder;

class AnimationStatic extends \Google\Model
{
  
  public $startTimeOffset;
  protected $xyType = NormalizedCoordinate::class;
  protected $xyDataType = '';

  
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


class_alias(AnimationStatic::class, 'Google_Service_Transcoder_AnimationStatic');
