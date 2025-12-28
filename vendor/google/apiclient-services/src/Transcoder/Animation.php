<?php


namespace Google\Service\Transcoder;

class Animation extends \Google\Model
{
  protected $animationEndType = AnimationEnd::class;
  protected $animationEndDataType = '';
  protected $animationFadeType = AnimationFade::class;
  protected $animationFadeDataType = '';
  protected $animationStaticType = AnimationStatic::class;
  protected $animationStaticDataType = '';

  
  public function setAnimationEnd(AnimationEnd $animationEnd)
  {
    $this->animationEnd = $animationEnd;
  }
  
  public function getAnimationEnd()
  {
    return $this->animationEnd;
  }
  
  public function setAnimationFade(AnimationFade $animationFade)
  {
    $this->animationFade = $animationFade;
  }
  
  public function getAnimationFade()
  {
    return $this->animationFade;
  }
  
  public function setAnimationStatic(AnimationStatic $animationStatic)
  {
    $this->animationStatic = $animationStatic;
  }
  
  public function getAnimationStatic()
  {
    return $this->animationStatic;
  }
}


class_alias(Animation::class, 'Google_Service_Transcoder_Animation');
