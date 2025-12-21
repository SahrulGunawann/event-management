<?php


namespace Google\Service\Slides;

class TableColumnProperties extends \Google\Model
{
  protected $columnWidthType = Dimension::class;
  protected $columnWidthDataType = '';

  
  public function setColumnWidth(Dimension $columnWidth)
  {
    $this->columnWidth = $columnWidth;
  }
  
  public function getColumnWidth()
  {
    return $this->columnWidth;
  }
}


class_alias(TableColumnProperties::class, 'Google_Service_Slides_TableColumnProperties');
