<?php


namespace Google\Service\Sheets;

class InterpolationPoint extends \Google\Model
{
  
  public const TYPE_INTERPOLATION_POINT_TYPE_UNSPECIFIED = 'INTERPOLATION_POINT_TYPE_UNSPECIFIED';
  
  public const TYPE_MIN = 'MIN';
  
  public const TYPE_MAX = 'MAX';
  
  public const TYPE_NUMBER = 'NUMBER';
  
  public const TYPE_PERCENT = 'PERCENT';
  
  public const TYPE_PERCENTILE = 'PERCENTILE';
  protected $colorType = Color::class;
  protected $colorDataType = '';
  protected $colorStyleType = ColorStyle::class;
  protected $colorStyleDataType = '';
  
  public $type;
  
  public $value;

  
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
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(InterpolationPoint::class, 'Google_Service_Sheets_InterpolationPoint');
