<?php


namespace Google\Service\Docs;

class ParagraphBorder extends \Google\Model
{
  
  public const DASH_STYLE_DASH_STYLE_UNSPECIFIED = 'DASH_STYLE_UNSPECIFIED';
  
  public const DASH_STYLE_SOLID = 'SOLID';
  
  public const DASH_STYLE_DOT = 'DOT';
  
  public const DASH_STYLE_DASH = 'DASH';
  protected $colorType = OptionalColor::class;
  protected $colorDataType = '';
  
  public $dashStyle;
  protected $paddingType = Dimension::class;
  protected $paddingDataType = '';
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
  
  public function setPadding(Dimension $padding)
  {
    $this->padding = $padding;
  }
  
  public function getPadding()
  {
    return $this->padding;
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


class_alias(ParagraphBorder::class, 'Google_Service_Docs_ParagraphBorder');
