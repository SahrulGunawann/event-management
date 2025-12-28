<?php


namespace Google\Service\Sheets;

class CellFormat extends \Google\Model
{
  
  public const HORIZONTAL_ALIGNMENT_HORIZONTAL_ALIGN_UNSPECIFIED = 'HORIZONTAL_ALIGN_UNSPECIFIED';
  
  public const HORIZONTAL_ALIGNMENT_LEFT = 'LEFT';
  
  public const HORIZONTAL_ALIGNMENT_CENTER = 'CENTER';
  
  public const HORIZONTAL_ALIGNMENT_RIGHT = 'RIGHT';
  
  public const HYPERLINK_DISPLAY_TYPE_HYPERLINK_DISPLAY_TYPE_UNSPECIFIED = 'HYPERLINK_DISPLAY_TYPE_UNSPECIFIED';
  
  public const HYPERLINK_DISPLAY_TYPE_LINKED = 'LINKED';
  
  public const HYPERLINK_DISPLAY_TYPE_PLAIN_TEXT = 'PLAIN_TEXT';
  
  public const TEXT_DIRECTION_TEXT_DIRECTION_UNSPECIFIED = 'TEXT_DIRECTION_UNSPECIFIED';
  
  public const TEXT_DIRECTION_LEFT_TO_RIGHT = 'LEFT_TO_RIGHT';
  
  public const TEXT_DIRECTION_RIGHT_TO_LEFT = 'RIGHT_TO_LEFT';
  
  public const VERTICAL_ALIGNMENT_VERTICAL_ALIGN_UNSPECIFIED = 'VERTICAL_ALIGN_UNSPECIFIED';
  
  public const VERTICAL_ALIGNMENT_TOP = 'TOP';
  
  public const VERTICAL_ALIGNMENT_MIDDLE = 'MIDDLE';
  
  public const VERTICAL_ALIGNMENT_BOTTOM = 'BOTTOM';
  
  public const WRAP_STRATEGY_WRAP_STRATEGY_UNSPECIFIED = 'WRAP_STRATEGY_UNSPECIFIED';
  
  public const WRAP_STRATEGY_OVERFLOW_CELL = 'OVERFLOW_CELL';
  
  public const WRAP_STRATEGY_LEGACY_WRAP = 'LEGACY_WRAP';
  
  public const WRAP_STRATEGY_CLIP = 'CLIP';
  
  public const WRAP_STRATEGY_WRAP = 'WRAP';
  protected $backgroundColorType = Color::class;
  protected $backgroundColorDataType = '';
  protected $backgroundColorStyleType = ColorStyle::class;
  protected $backgroundColorStyleDataType = '';
  protected $bordersType = Borders::class;
  protected $bordersDataType = '';
  
  public $horizontalAlignment;
  
  public $hyperlinkDisplayType;
  protected $numberFormatType = NumberFormat::class;
  protected $numberFormatDataType = '';
  protected $paddingType = Padding::class;
  protected $paddingDataType = '';
  
  public $textDirection;
  protected $textFormatType = TextFormat::class;
  protected $textFormatDataType = '';
  protected $textRotationType = TextRotation::class;
  protected $textRotationDataType = '';
  
  public $verticalAlignment;
  
  public $wrapStrategy;

  
  public function setBackgroundColor(Color $backgroundColor)
  {
    $this->backgroundColor = $backgroundColor;
  }
  
  public function getBackgroundColor()
  {
    return $this->backgroundColor;
  }
  
  public function setBackgroundColorStyle(ColorStyle $backgroundColorStyle)
  {
    $this->backgroundColorStyle = $backgroundColorStyle;
  }
  
  public function getBackgroundColorStyle()
  {
    return $this->backgroundColorStyle;
  }
  
  public function setBorders(Borders $borders)
  {
    $this->borders = $borders;
  }
  
  public function getBorders()
  {
    return $this->borders;
  }
  
  public function setHorizontalAlignment($horizontalAlignment)
  {
    $this->horizontalAlignment = $horizontalAlignment;
  }
  
  public function getHorizontalAlignment()
  {
    return $this->horizontalAlignment;
  }
  
  public function setHyperlinkDisplayType($hyperlinkDisplayType)
  {
    $this->hyperlinkDisplayType = $hyperlinkDisplayType;
  }
  
  public function getHyperlinkDisplayType()
  {
    return $this->hyperlinkDisplayType;
  }
  
  public function setNumberFormat(NumberFormat $numberFormat)
  {
    $this->numberFormat = $numberFormat;
  }
  
  public function getNumberFormat()
  {
    return $this->numberFormat;
  }
  
  public function setPadding(Padding $padding)
  {
    $this->padding = $padding;
  }
  
  public function getPadding()
  {
    return $this->padding;
  }
  
  public function setTextDirection($textDirection)
  {
    $this->textDirection = $textDirection;
  }
  
  public function getTextDirection()
  {
    return $this->textDirection;
  }
  
  public function setTextFormat(TextFormat $textFormat)
  {
    $this->textFormat = $textFormat;
  }
  
  public function getTextFormat()
  {
    return $this->textFormat;
  }
  
  public function setTextRotation(TextRotation $textRotation)
  {
    $this->textRotation = $textRotation;
  }
  
  public function getTextRotation()
  {
    return $this->textRotation;
  }
  
  public function setVerticalAlignment($verticalAlignment)
  {
    $this->verticalAlignment = $verticalAlignment;
  }
  
  public function getVerticalAlignment()
  {
    return $this->verticalAlignment;
  }
  
  public function setWrapStrategy($wrapStrategy)
  {
    $this->wrapStrategy = $wrapStrategy;
  }
  
  public function getWrapStrategy()
  {
    return $this->wrapStrategy;
  }
}


class_alias(CellFormat::class, 'Google_Service_Sheets_CellFormat');
