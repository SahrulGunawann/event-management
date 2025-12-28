<?php


namespace Google\Service\Slides;

class SolidFill extends \Google\Model
{
  
  public $alpha;
  protected $colorType = OpaqueColor::class;
  protected $colorDataType = '';

  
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
}


class_alias(SolidFill::class, 'Google_Service_Slides_SolidFill');
