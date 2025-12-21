<?php


namespace Google\Service\Sheets;

class Border extends \Google\Model
{
  
  public const STYLE_STYLE_UNSPECIFIED = 'STYLE_UNSPECIFIED';
  
  public const STYLE_DOTTED = 'DOTTED';
  
  public const STYLE_DASHED = 'DASHED';
  
  public const STYLE_SOLID = 'SOLID';
  
  public const STYLE_SOLID_MEDIUM = 'SOLID_MEDIUM';
  
  public const STYLE_SOLID_THICK = 'SOLID_THICK';
  
  public const STYLE_NONE = 'NONE';
  
  public const STYLE_DOUBLE = 'DOUBLE';
  protected $colorType = Color::class;
  protected $colorDataType = '';
  protected $colorStyleType = ColorStyle::class;
  protected $colorStyleDataType = '';
  
  public $style;
  
  public $width;

  
  public function setColor(Color $color)
  {
    $this->color = $color;
  }
  
  public function getColor()
  {
    return $this->color;
  }
  
  public function setColorStyle(ColorStyle $colorStyle)
  {
    $this->colorStyle = $colorStyle;
  }
  
  public function getColorStyle()
  {
    return $this->colorStyle;
  }
  
  public function setStyle($style)
  {
    $this->style = $style;
  }
  
  public function getStyle()
  {
    return $this->style;
  }
  
  public function setWidth($width)
  {
    $this->width = $width;
  }
  
  public function getWidth()
  {
    return $this->width;
  }
}


class_alias(Border::class, 'Google_Service_Sheets_Border');
