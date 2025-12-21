<?php


namespace Google\Service\Sheets;

class UpdateDimensionPropertiesRequest extends \Google\Model
{
  protected $dataSourceSheetRangeType = DataSourceSheetDimensionRange::class;
  protected $dataSourceSheetRangeDataType = '';
  
  public $fields;
  protected $propertiesType = DimensionProperties::class;
  protected $propertiesDataType = '';
  protected $rangeType = DimensionRange::class;
  protected $rangeDataType = '';

  
  public function setDataSourceSheetRange(DataSourceSheetDimensionRange $dataSourceSheetRange)
  {
    $this->dataSourceSheetRange = $dataSourceSheetRange;
  }
  
  public function getDataSourceSheetRange()
  {
    return $this->dataSourceSheetRange;
  }
  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setProperties(DimensionProperties $properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
  
  public function setRange(DimensionRange $range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
  }
}


class_alias(UpdateDimensionPropertiesRequest::class, 'Google_Service_Sheets_UpdateDimensionPropertiesRequest');
