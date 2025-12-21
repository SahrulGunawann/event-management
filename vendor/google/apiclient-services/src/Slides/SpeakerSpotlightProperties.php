<?php


namespace Google\Service\Slides;

class SpeakerSpotlightProperties extends \Google\Model
{
  protected $outlineType = Outline::class;
  protected $outlineDataType = '';
  protected $shadowType = Shadow::class;
  protected $shadowDataType = '';

  
  public function setOutline(Outline $outline)
  {
    $this->outline = $outline;
  }
  
  public function getOutline()
  {
    return $this->outline;
  }
  
  public function setShadow(Shadow $shadow)
  {
    $this->shadow = $shadow;
  }
  
  public function getShadow()
  {
    return $this->shadow;
  }
}


class_alias(SpeakerSpotlightProperties::class, 'Google_Service_Slides_SpeakerSpotlightProperties');
