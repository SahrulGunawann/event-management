<?php


namespace Google\Service\Sheets;

class WaterfallChartColumnStyle extends \Google\Model
{
  protected $colorType = Color::class;
  protected $colorDataType = '';
  protected $colorStyleType = ColorStyle::class;
  protected $colorStyleDataType = '';
  
  public $label;

  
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
  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
}


class_alias(WaterfallChartColumnStyle::class, 'Google_Service_Sheets_WaterfallChartColumnStyle');
