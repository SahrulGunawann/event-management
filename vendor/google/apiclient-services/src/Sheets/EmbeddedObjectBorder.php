<?php


namespace Google\Service\Sheets;

class EmbeddedObjectBorder extends \Google\Model
{
  protected $colorType = Color::class;
  protected $colorDataType = '';
  protected $colorStyleType = ColorStyle::class;
  protected $colorStyleDataType = '';

  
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
}


class_alias(EmbeddedObjectBorder::class, 'Google_Service_Sheets_EmbeddedObjectBorder');
