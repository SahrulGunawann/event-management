<?php


namespace Google\Service\Sheets;

class ColorStyle extends \Google\Model
{
  
  public const THEME_COLOR_THEME_COLOR_TYPE_UNSPECIFIED = 'THEME_COLOR_TYPE_UNSPECIFIED';
  
  public const THEME_COLOR_TEXT = 'TEXT';
  
  public const THEME_COLOR_BACKGROUND = 'BACKGROUND';
  
  public const THEME_COLOR_ACCENT1 = 'ACCENT1';
  
  public const THEME_COLOR_ACCENT2 = 'ACCENT2';
  
  public const THEME_COLOR_ACCENT3 = 'ACCENT3';
  
  public const THEME_COLOR_ACCENT4 = 'ACCENT4';
  
  public const THEME_COLOR_ACCENT5 = 'ACCENT5';
  
  public const THEME_COLOR_ACCENT6 = 'ACCENT6';
  
  public const THEME_COLOR_LINK = 'LINK';
  protected $rgbColorType = Color::class;
  protected $rgbColorDataType = '';
  
  public $themeColor;

  
  public function setRgbColor(Color $rgbColor)
  {
    $this->rgbColor = $rgbColor;
  }
  
  public function getRgbColor()
  {
    return $this->rgbColor;
  }
  
  public function setThemeColor($themeColor)
  {
    $this->themeColor = $themeColor;
  }
  
  public function getThemeColor()
  {
    return $this->themeColor;
  }
}


class_alias(ColorStyle::class, 'Google_Service_Sheets_ColorStyle');
