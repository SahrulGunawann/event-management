<?php


namespace Google\Service\Docs;

class EmbeddedObjectBorder extends \Google\Model
{
  
  public const DASH_STYLE_DASH_STYLE_UNSPECIFIED = 'DASH_STYLE_UNSPECIFIED';
  
  public const DASH_STYLE_SOLID = 'SOLID';
  
  public const DASH_STYLE_DOT = 'DOT';
  
  public const DASH_STYLE_DASH = 'DASH';
  
  public const PROPERTY_STATE_RENDERED = 'RENDERED';
  
  public const PROPERTY_STATE_NOT_RENDERED = 'NOT_RENDERED';
  protected $colorType = OptionalColor::class;
  protected $colorDataType = '';
  
  public $dashStyle;
  
  public $propertyState;
  protected $widthType = Dimension::class;
  protected $widthDataType = '';

  
  public function setColor(OptionalColor $color)
  {
    $this->color = $color;
  }
  
  public function getColor()
  {
    return $this->color;
  }
  
  public function setDashStyle($dashStyle)
  {
    $this->dashStyle = $dashStyle;
  }
  
  public function getDashStyle()
  {
    return $this->dashStyle;
  }
  
  public function setPropertyState($propertyState)
  {
    $this->propertyState = $propertyState;
  }
  
  public function getPropertyState()
  {
    return $this->propertyState;
  }
  
  public function setWidth(Dimension $width)
  {
    $this->width = $width;
  }
  
  public function getWidth()
  {
    return $this->width;
  }
}


class_alias(EmbeddedObjectBorder::class, 'Google_Service_Docs_EmbeddedObjectBorder');
