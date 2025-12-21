<?php


namespace Google\Service\Sheets;

class SlicerSpec extends \Google\Model
{
  
  public const HORIZONTAL_ALIGNMENT_HORIZONTAL_ALIGN_UNSPECIFIED = 'HORIZONTAL_ALIGN_UNSPECIFIED';
  
  public const HORIZONTAL_ALIGNMENT_LEFT = 'LEFT';
  
  public const HORIZONTAL_ALIGNMENT_CENTER = 'CENTER';
  
  public const HORIZONTAL_ALIGNMENT_RIGHT = 'RIGHT';
  
  public $applyToPivotTables;
  protected $backgroundColorType = Color::class;
  protected $backgroundColorDataType = '';
  protected $backgroundColorStyleType = ColorStyle::class;
  protected $backgroundColorStyleDataType = '';
  
  public $columnIndex;
  protected $dataRangeType = GridRange::class;
  protected $dataRangeDataType = '';
  protected $filterCriteriaType = FilterCriteria::class;
  protected $filterCriteriaDataType = '';
  
  public $horizontalAlignment;
  protected $textFormatType = TextFormat::class;
  protected $textFormatDataType = '';
  
  public $title;

  
  public function setApplyToPivotTables($applyToPivotTables)
  {
    $this->applyToPivotTables = $applyToPivotTables;
  }
  
  public function getApplyToPivotTables()
  {
    return $this->applyToPivotTables;
  }
  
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
  
  public function setColumnIndex($columnIndex)
  {
    $this->columnIndex = $columnIndex;
  }
  
  public function getColumnIndex()
  {
    return $this->columnIndex;
  }
  
  public function setDataRange(GridRange $dataRange)
  {
    $this->dataRange = $dataRange;
  }
  
  public function getDataRange()
  {
    return $this->dataRange;
  }
  
  public function setFilterCriteria(FilterCriteria $filterCriteria)
  {
    $this->filterCriteria = $filterCriteria;
  }
  
  public function getFilterCriteria()
  {
    return $this->filterCriteria;
  }
  
  public function setHorizontalAlignment($horizontalAlignment)
  {
    $this->horizontalAlignment = $horizontalAlignment;
  }
  
  public function getHorizontalAlignment()
  {
    return $this->horizontalAlignment;
  }
  
  public function setTextFormat(TextFormat $textFormat)
  {
    $this->textFormat = $textFormat;
  }
  
  public function getTextFormat()
  {
    return $this->textFormat;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(SlicerSpec::class, 'Google_Service_Sheets_SlicerSpec');
