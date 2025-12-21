<?php


namespace Google\Service\Slides;

class ColorStop extends \Google\Model
{
  
  public $alpha;
  protected $colorType = OpaqueColor::class;
  protected $colorDataType = '';
  
  public $position;

  
  public function setAlpha($alpha)
  {
    $this->alpha = $alpha;
  }
  
  public function getAlpha()
  {
    return $this->alpha;
  }
  
  public function setColor(OpaqueColor $color)
  {
    $this->color = $color;
  }
  
  public function getColor()
  {
    return $this->color;
  }
  
  public function setPosition($position)
  {
    $this->position = $position;
  }
  
  public function getPosition()
  {
    return $this->position;
  }
}


class_alias(ColorStop::class, 'Google_Service_Slides_ColorStop');
