<?php


namespace Google\Service\Slides;

class TableBorderCell extends \Google\Model
{
  protected $locationType = TableCellLocation::class;
  protected $locationDataType = '';
  protected $tableBorderPropertiesType = TableBorderProperties::class;
  protected $tableBorderPropertiesDataType = '';

  
  public function setLocation(TableCellLocation $location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setTableBorderProperties(TableBorderProperties $tableBorderProperties)
  {
    $this->tableBorderProperties = $tableBorderProperties;
  }
  
  public function getTableBorderProperties()
  {
    return $this->tableBorderProperties;
  }
}


class_alias(TableBorderCell::class, 'Google_Service_Slides_TableBorderCell');
