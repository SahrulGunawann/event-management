<?php


namespace Google\Service\Slides;

class TableCellProperties extends \Google\Model
{
  
  public const CONTENT_ALIGNMENT_CONTENT_ALIGNMENT_UNSPECIFIED = 'CONTENT_ALIGNMENT_UNSPECIFIED';
  
  public const CONTENT_ALIGNMENT_CONTENT_ALIGNMENT_UNSUPPORTED = 'CONTENT_ALIGNMENT_UNSUPPORTED';
  
  public const CONTENT_ALIGNMENT_TOP = 'TOP';
  
  public const CONTENT_ALIGNMENT_MIDDLE = 'MIDDLE';
  
  public const CONTENT_ALIGNMENT_BOTTOM = 'BOTTOM';
  
  public $contentAlignment;
  protected $tableCellBackgroundFillType = TableCellBackgroundFill::class;
  protected $tableCellBackgroundFillDataType = '';

  
  public function setContentAlignment($contentAlignment)
  {
    $this->contentAlignment = $contentAlignment;
  }
  
  public function getContentAlignment()
  {
    return $this->contentAlignment;
  }
  
  public function setTableCellBackgroundFill(TableCellBackgroundFill $tableCellBackgroundFill)
  {
    $this->tableCellBackgroundFill = $tableCellBackgroundFill;
  }
  
  public function getTableCellBackgroundFill()
  {
    return $this->tableCellBackgroundFill;
  }
}


class_alias(TableCellProperties::class, 'Google_Service_Slides_TableCellProperties');
