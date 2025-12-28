<?php


namespace Google\Service\Slides;

class OpaqueColor extends \Google\Model
{
  
  public const THEME_COLOR_THEME_COLOR_TYPE_UNSPECIFIED = 'THEME_COLOR_TYPE_UNSPECIFIED';
  
  public const THEME_COLOR_DARK1 = 'DARK1';
  
  public const THEME_COLOR_LIGHT1 = 'LIGHT1';
  
  public const THEME_COLOR_DARK2 = 'DARK2';
  
  public const THEME_COLOR_LIGHT2 = 'LIGHT2';
  
  public const THEME_COLOR_ACCENT1 = 'ACCENT1';
  
  public const THEME_COLOR_ACCENT2 = 'ACCENT2';
  
  public const THEME_COLOR_ACCENT3 = 'ACCENT3';
  
  public const THEME_COLOR_ACCENT4 = 'ACCENT4';
  
  public const THEME_COLOR_ACCENT5 = 'ACCENT5';
  
  public const THEME_COLOR_ACCENT6 = 'ACCENT6';
  
  public const THEME_COLOR_HYPERLINK = 'HYPERLINK';
  
  public const THEME_COLOR_FOLLOWED_HYPERLINK = 'FOLLOWED_HYPERLINK';
  
  public const THEME_COLOR_TEXT1 = 'TEXT1';
  
  public const THEME_COLOR_BACKGROUND1 = 'BACKGROUND1';
  
  public const THEME_COLOR_TEXT2 = 'TEXT2';
  
  public const THEME_COLOR_BACKGROUND2 = 'BACKGROUND2';
  protected $rgbColorType = RgbColor::class;
  protected $rgbColorDataType = '';
  
  public $themeColor;

  
  public function setRgbColor(RgbColor $rgbColor)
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


class_alias(OpaqueColor::class, 'Google_Service_Slides_OpaqueColor');
