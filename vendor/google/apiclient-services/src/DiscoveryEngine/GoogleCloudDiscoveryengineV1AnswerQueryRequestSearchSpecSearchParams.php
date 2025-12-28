<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AnswerQueryRequestSearchSpecSearchParams extends \Google\Collection
{
  
  public const SEARCH_RESULT_MODE_SEARCH_RESULT_MODE_UNSPECIFIED = 'SEARCH_RESULT_MODE_UNSPECIFIED';
  
  public const SEARCH_RESULT_MODE_DOCUMENTS = 'DOCUMENTS';
  
  public const SEARCH_RESULT_MODE_CHUNKS = 'CHUNKS';
  protected $collection_key = 'dataStoreSpecs';
  protected $boostSpecType = GoogleCloudDiscoveryengineV1SearchRequestBoostSpec::class;
  protected $boostSpecDataType = '';
  protected $dataStoreSpecsType = GoogleCloudDiscoveryengineV1SearchRequestDataStoreSpec::class;
  protected $dataStoreSpecsDataType = 'array';
  
  public $filter;
  
  public $maxReturnResults;
  
  public $orderBy;
  
  public $searchResultMode;

  
  public function setBoostSpec(GoogleCloudDiscoveryengineV1SearchRequestBoostSpec $boostSpec)
  {
    $this->boostSpec = $boostSpec;
  }
  
  public function getBoostSpec()
  {
    return $this->boostSpec;
  }
  
  public function setDataStoreSpecs($dataStoreSpecs)
  {
    $this->dataStoreSpecs = $dataStoreSpecs;
  }
  
  public function getDataStoreSpecs()
  {
    return $this->dataStoreSpecs;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setMaxReturnResults($maxReturnResults)
  {
    $this->maxReturnResults = $maxReturnResults;
  }
  
  public function getMaxReturnResults()
  {
    return $this->maxReturnResults;
  }
  
  public function setOrderBy($orderBy)
  {
    $this->orderBy = $orderBy;
  }
  
  public function getOrderBy()
  {
    return $this->orderBy;
  }
  
  public function setSearchResultMode($searchResultMode)
  {
    $this->searchResultMode = $searchResultMode;
  }
  
  public function getSearchResultMode()
  {
    return $this->searchResultMode;
  }
}


class_alias(GoogleCloudDiscoveryengineV1AnswerQueryRequestSearchSpecSearchParams::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AnswerQueryRequestSearchSpecSearchParams');
