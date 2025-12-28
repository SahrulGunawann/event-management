<?php


namespace Google\Service\Sheets;

class BaselineValueFormat extends \Google\Model
{
  
  public const COMPARISON_TYPE_COMPARISON_TYPE_UNDEFINED = 'COMPARISON_TYPE_UNDEFINED';
  
  public const COMPARISON_TYPE_ABSOLUTE_DIFFERENCE = 'ABSOLUTE_DIFFERENCE';
  
  public const COMPARISON_TYPE_PERCENTAGE_DIFFERENCE = 'PERCENTAGE_DIFFERENCE';
  
  public $comparisonType;
  
  public $description;
  protected $negativeColorType = Color::class;
  protected $negativeColorDataType = '';
  protected $negativeColorStyleType = ColorStyle::class;
  protected $negativeColorStyleDataType = '';
  protected $positionType = TextPosition::class;
  protected $positionDataType = '';
  protected $positiveColorType = Color::class;
  protected $positiveColorDataType = '';
  protected $positiveColorStyleType = ColorStyle::class;
  protected $positiveColorStyleDataType = '';
  protected $textFormatType = TextFormat::class;
  protected $textFormatDataType = '';

  
  public function setComparisonType($comparisonType)
  {
    $this->comparisonType = $comparisonType;
  }
  
  public function getComparisonType()
  {
    return $this->comparisonType;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setNegativeColor(Color $negativeColor)
  {
    $this->negativeColor = $negativeColor;
  }
  
  public function getNegativeColor()
  {
    return $this->negativeColor;
  }
  
  public function setNegativeColorStyle(ColorStyle $negativeColorStyle)
  {
    $this->negativeColorStyle = $negativeColorStyle;
  }
  
  public function getNegativeColorStyle()
  {
    return $this->negativeColorStyle;
  }
  
  public function setPosition(TextPosition $position)
  {
    $this->position = $position;
  }
  
  public function getPosition()
  {
    return $this->position;
  }
  
  public function setPositiveColor(Color $positiveColor)
  {
    $this->positiveColor = $positiveColor;
  }
  
  public function getPositiveColor()
  {
    return $this->positiveColor;
  }
  
  public function setPositiveColorStyle(ColorStyle $positiveColorStyle)
  {
    $this->positiveColorStyle = $positiveColorStyle;
  }
  
  public function getPositiveColorStyle()
  {
    return $this->positiveColorStyle;
  }
  
  public function setTextFormat(TextFormat $textFormat)
  {
    $this->textFormat = $textFormat;
  }
  
  public function getTextFormat()
  {
    return $this->textFormat;
  }
}


class_alias(BaselineValueFormat::class, 'Google_Service_Sheets_BaselineValueFormat');
