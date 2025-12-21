<?php


namespace Google\Service\Sheets;

class MatchedValueRange extends \Google\Collection
{
  protected $collection_key = 'dataFilters';
  protected $dataFiltersType = DataFilter::class;
  protected $dataFiltersDataType = 'array';
  protected $valueRangeType = ValueRange::class;
  protected $valueRangeDataType = '';

  
  public function setDataFilters($dataFilters)
  {
    $this->dataFilters = $dataFilters;
  }
  
  public function getDataFilters()
  {
    return $this->dataFilters;
  }
  
  public function setValueRange(ValueRange $valueRange)
  {
    $this->valueRange = $valueRange;
  }
  
  public function getValueRange()
  {
    return $this->valueRange;
  }
}


class_alias(MatchedValueRange::class, 'Google_Service_Sheets_MatchedValueRange');
