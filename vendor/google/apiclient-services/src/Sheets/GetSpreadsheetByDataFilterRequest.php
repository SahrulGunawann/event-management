<?php


namespace Google\Service\Sheets;

class GetSpreadsheetByDataFilterRequest extends \Google\Collection
{
  protected $collection_key = 'dataFilters';
  protected $dataFiltersType = DataFilter::class;
  protected $dataFiltersDataType = 'array';
  
  public $excludeTablesInBandedRanges;
  
  public $includeGridData;

  
  public function setDataFilters($dataFilters)
  {
    $this->dataFilters = $dataFilters;
  }
  
  public function getDataFilters()
  {
    return $this->dataFilters;
  }
  
  public function setExcludeTablesInBandedRanges($excludeTablesInBandedRanges)
  {
    $this->excludeTablesInBandedRanges = $excludeTablesInBandedRanges;
  }
  
  public function getExcludeTablesInBandedRanges()
  {
    return $this->excludeTablesInBandedRanges;
  }
  
  public function setIncludeGridData($includeGridData)
  {
    $this->includeGridData = $includeGridData;
  }
  
  public function getIncludeGridData()
  {
    return $this->includeGridData;
  }
}


class_alias(GetSpreadsheetByDataFilterRequest::class, 'Google_Service_Sheets_GetSpreadsheetByDataFilterRequest');
