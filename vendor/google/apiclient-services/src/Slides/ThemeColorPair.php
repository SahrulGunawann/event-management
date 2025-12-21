<?php


namespace Google\Service\Slides;

class ThemeColorPair extends \Google\Model
{
  
  public const TYPE_THEME_COLOR_TYPE_UNSPECIFIED = 'THEME_COLOR_TYPE_UNSPECIFIED';
  
  public const TYPE_DARK1 = 'DARK1';
  
  public const TYPE_LIGHT1 = 'LIGHT1';
  
  public const TYPE_DARK2 = 'DARK2';
  
  public const TYPE_LIGHT2 = 'LIGHT2';
  
  public const TYPE_ACCENT1 = 'ACCENT1';
  
  public const TYPE_ACCENT2 = 'ACCENT2';
  
  public const TYPE_ACCENT3 = 'ACCENT3';
  
  public const TYPE_ACCENT4 = 'ACCENT4';
  
  public const TYPE_ACCENT5 = 'ACCENT5';
  
  public const TYPE_ACCENT6 = 'ACCENT6';
  
  public const TYPE_HYPERLINK = 'HYPERLINK';
  
  public const TYPE_FOLLOWED_HYPERLINK = 'FOLLOWED_HYPERLINK';
  
  public const TYPE_TEXT1 = 'TEXT1';
  
  public const TYPE_BACKGROUND1 = 'BACKGROUND1';
  
  public const TYPE_TEXT2 = 'TEXT2';
  
  public const TYPE_BACKGROUND2 = 'BACKGROUND2';
  protected $colorType = RgbColor::class;
  protected $colorDataType = '';
  
  public $type;

  
  public function setColor(RgbColor $color)
  {
    $this->color = $color;
  }
  
  public function getColor()
  {
    return $this->color;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(ThemeColorPair::class, 'Google_Service_Slides_ThemeColorPair');
