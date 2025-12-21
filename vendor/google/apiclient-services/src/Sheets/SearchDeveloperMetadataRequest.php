<?php


namespace Google\Service\Sheets;

class SearchDeveloperMetadataRequest extends \Google\Collection
{
  protected $collection_key = 'dataFilters';
  protected $dataFiltersType = DataFilter::class;
  protected $dataFiltersDataType = 'array';

  
  public function setDataFilters($dataFilters)
  {
    $this->dataFilters = $dataFilters;
  }
  
  public function getDataFilters()
  {
    return $this->dataFilters;
  }
}


class_alias(SearchDeveloperMetadataRequest::class, 'Google_Service_Sheets_SearchDeveloperMetadataRequest');
