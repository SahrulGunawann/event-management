<?php


namespace Google\Service\Slides;

class TableCell extends \Google\Model
{
  
  public $columnSpan;
  protected $locationType = TableCellLocation::class;
  protected $locationDataType = '';
  
  public $rowSpan;
  protected $tableCellPropertiesType = TableCellProperties::class;
  protected $tableCellPropertiesDataType = '';
  protected $textType = TextContent::class;
  protected $textDataType = '';

  
  public function setColumnSpan($columnSpan)
  {
    $this->columnSpan = $columnSpan;
  }
  
  public function getColumnSpan()
  {
    return $this->columnSpan;
  }
  
  public function setLocation(TableCellLocation $location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setRowSpan($rowSpan)
  {
    $this->rowSpan = $rowSpan;
  }
  
  public function getRowSpan()
  {
    return $this->rowSpan;
  }
  
  public function setTableCellProperties(TableCellProperties $tableCellProperties)
  {
    $this->tableCellProperties = $tableCellProperties;
  }
  
  public function getTableCellProperties()
  {
    return $this->tableCellProperties;
  }
  
  public function setText(TextContent $text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(TableCell::class, 'Google_Service_Slides_TableCell');
