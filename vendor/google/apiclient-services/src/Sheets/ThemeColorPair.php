<?php


namespace Google\Service\Sheets;

class ThemeColorPair extends \Google\Model
{
  
  public const COLOR_TYPE_THEME_COLOR_TYPE_UNSPECIFIED = 'THEME_COLOR_TYPE_UNSPECIFIED';
  
  public const COLOR_TYPE_TEXT = 'TEXT';
  
  public const COLOR_TYPE_BACKGROUND = 'BACKGROUND';
  
  public const COLOR_TYPE_ACCENT1 = 'ACCENT1';
  
  public const COLOR_TYPE_ACCENT2 = 'ACCENT2';
  
  public const COLOR_TYPE_ACCENT3 = 'ACCENT3';
  
  public const COLOR_TYPE_ACCENT4 = 'ACCENT4';
  
  public const COLOR_TYPE_ACCENT5 = 'ACCENT5';
  
  public const COLOR_TYPE_ACCENT6 = 'ACCENT6';
  
  public const COLOR_TYPE_LINK = 'LINK';
  protected $colorDataType = '';
  
  public $colorType;

  
  public function setColor(ColorStyle $color)
  {
    $this->color = $color;
  }
  
  public function getColor()
  {
    return $this->color;
  }
  
  public function setColorType($colorType)
  {
    $this->colorType = $colorType;
  }
  
  public function getColorType()
  {
    return $this->colorType;
  }
}


class_alias(ThemeColorPair::class, 'Google_Service_Sheets_ThemeColorPair');
