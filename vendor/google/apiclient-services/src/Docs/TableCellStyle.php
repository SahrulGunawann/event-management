<?php


namespace Google\Service\Docs;

class TableCellStyle extends \Google\Model
{
  
  public const CONTENT_ALIGNMENT_CONTENT_ALIGNMENT_UNSPECIFIED = 'CONTENT_ALIGNMENT_UNSPECIFIED';
  
  public const CONTENT_ALIGNMENT_CONTENT_ALIGNMENT_UNSUPPORTED = 'CONTENT_ALIGNMENT_UNSUPPORTED';
  
  public const CONTENT_ALIGNMENT_TOP = 'TOP';
  
  public const CONTENT_ALIGNMENT_MIDDLE = 'MIDDLE';
  
  public const CONTENT_ALIGNMENT_BOTTOM = 'BOTTOM';
  protected $backgroundColorType = OptionalColor::class;
  protected $backgroundColorDataType = '';
  protected $borderBottomType = TableCellBorder::class;
  protected $borderBottomDataType = '';
  protected $borderLeftType = TableCellBorder::class;
  protected $borderLeftDataType = '';
  protected $borderRightType = TableCellBorder::class;
  protected $borderRightDataType = '';
  protected $borderTopType = TableCellBorder::class;
  protected $borderTopDataType = '';
  
  public $columnSpan;
  
  public $contentAlignment;
  protected $paddingBottomType = Dimension::class;
  protected $paddingBottomDataType = '';
  protected $paddingLeftType = Dimension::class;
  protected $paddingLeftDataType = '';
  protected $paddingRightType = Dimension::class;
  protected $paddingRightDataType = '';
  protected $paddingTopType = Dimension::class;
  protected $paddingTopDataType = '';
  
  public $rowSpan;

  
  public function setBackgroundColor(OptionalColor $backgroundColor)
  {
    $this->backgroundColor = $backgroundColor;
  }
  
  public function getBackgroundColor()
  {
    return $this->backgroundColor;
  }
  
  public function setBorderBottom(TableCellBorder $borderBottom)
  {
    $this->borderBottom = $borderBottom;
  }
  
  public function getBorderBottom()
  {
    return $this->borderBottom;
  }
  
  public function setBorderLeft(TableCellBorder $borderLeft)
  {
    $this->borderLeft = $borderLeft;
  }
  
  public function getBorderLeft()
  {
    return $this->borderLeft;
  }
  
  public function setBorderRight(TableCellBorder $borderRight)
  {
    $this->borderRight = $borderRight;
  }
  
  public function getBorderRight()
  {
    return $this->borderRight;
  }
  
  public function setBorderTop(TableCellBorder $borderTop)
  {
    $this->borderTop = $borderTop;
  }
  
  public function getBorderTop()
  {
    return $this->borderTop;
  }
  
  public function setColumnSpan($columnSpan)
  {
    $this->columnSpan = $columnSpan;
  }
  
  public function getColumnSpan()
  {
    return $this->columnSpan;
  }
  
  public function setContentAlignment($contentAlignment)
  {
    $this->contentAlignment = $contentAlignment;
  }
  
  public function getContentAlignment()
  {
    return $this->contentAlignment;
  }
  
  public function setPaddingBottom(Dimension $paddingBottom)
  {
    $this->paddingBottom = $paddingBottom;
  }
  
  public function getPaddingBottom()
  {
    return $this->paddingBottom;
  }
  
  public function setPaddingLeft(Dimension $paddingLeft)
  {
    $this->paddingLeft = $paddingLeft;
  }
  
  public function getPaddingLeft()
  {
    return $this->paddingLeft;
  }
  
  public function setPaddingRight(Dimension $paddingRight)
  {
    $this->paddingRight = $paddingRight;
  }
  
  public function getPaddingRight()
  {
    return $this->paddingRight;
  }
  
  public function setPaddingTop(Dimension $paddingTop)
  {
    $this->paddingTop = $paddingTop;
  }
  
  public function getPaddingTop()
  {
    return $this->paddingTop;
  }
  
  public function setRowSpan($rowSpan)
  {
    $this->rowSpan = $rowSpan;
  }
  
  public function getRowSpan()
  {
    return $this->rowSpan;
  }
}


class_alias(TableCellStyle::class, 'Google_Service_Docs_TableCellStyle');
