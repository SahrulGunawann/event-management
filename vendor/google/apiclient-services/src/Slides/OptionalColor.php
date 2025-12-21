<?php


namespace Google\Service\Slides;

class OptionalColor extends \Google\Model
{
  protected $opaqueColorType = OpaqueColor::class;
  protected $opaqueColorDataType = '';

  
  public function setOpaqueColor(OpaqueColor $opaqueColor)
  {
    $this->opaqueColor = $opaqueColor;
  }
  
  public function getOpaqueColor()
  {
    return $this->opaqueColor;
  }
}


class_alias(OptionalColor::class, 'Google_Service_Slides_OptionalColor');
