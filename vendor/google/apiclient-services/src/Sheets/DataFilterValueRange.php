<?php


namespace Google\Service\Sheets;

class DataFilterValueRange extends \Google\Collection
{
  
  public const MAJOR_DIMENSION_DIMENSION_UNSPECIFIED = 'DIMENSION_UNSPECIFIED';
  
  public const MAJOR_DIMENSION_ROWS = 'ROWS';
  
  public const MAJOR_DIMENSION_COLUMNS = 'COLUMNS';
  protected $collection_key = 'values';
  protected $dataFilterType = DataFilter::class;
  protected $dataFilterDataType = '';
  
  public $majorDimension;
  
  public $values;

  
  public function setDataFilter(DataFilter $dataFilter)
  {
    $this->dataFilter = $dataFilter;
  }
  
  public function getDataFilter()
  {
    return $this->dataFilter;
  }
  
  public function setMajorDimension($majorDimension)
  {
    $this->majorDimension = $majorDimension;
  }
  
  public function getMajorDimension()
  {
    return $this->majorDimension;
  }
  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(DataFilterValueRange::class, 'Google_Service_Sheets_DataFilterValueRange');
