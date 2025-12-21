<?php


namespace Google\Service\Slides;

class TableRange extends \Google\Model
{
  
  public $columnSpan;
  protected $locationType = TableCellLocation::class;
  protected $locationDataType = '';
  
  public $rowSpan;

  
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
}


class_alias(TableRange::class, 'Google_Service_Slides_TableRange');
