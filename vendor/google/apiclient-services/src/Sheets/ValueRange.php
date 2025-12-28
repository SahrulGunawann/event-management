<?php


namespace Google\Service\Sheets;

class ValueRange extends \Google\Collection
{
  
  public const MAJOR_DIMENSION_DIMENSION_UNSPECIFIED = 'DIMENSION_UNSPECIFIED';
  
  public const MAJOR_DIMENSION_ROWS = 'ROWS';
  
  public const MAJOR_DIMENSION_COLUMNS = 'COLUMNS';
  protected $collection_key = 'values';
  
  public $majorDimension;
  
  public $range;
  
  public $values;

  
  public function setMajorDimension($majorDimension)
  {
    $this->majorDimension = $majorDimension;
  }
  
  public function getMajorDimension()
  {
    return $this->majorDimension;
  }
  
  public function setRange($range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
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


class_alias(ValueRange::class, 'Google_Service_Sheets_ValueRange');
