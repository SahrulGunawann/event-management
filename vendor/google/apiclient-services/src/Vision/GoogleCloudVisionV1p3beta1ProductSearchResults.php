<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p3beta1ProductSearchResults extends \Google\Collection
{
  protected $collection_key = 'results';
  
  public $indexTime;
  protected $productGroupedResultsType = GoogleCloudVisionV1p3beta1ProductSearchResultsGroupedResult::class;
  protected $productGroupedResultsDataType = 'array';
  protected $resultsType = GoogleCloudVisionV1p3beta1ProductSearchResultsResult::class;
  protected $resultsDataType = 'array';

  
  public function setIndexTime($indexTime)
  {
    $this->indexTime = $indexTime;
  }
  
  public function getIndexTime()
  {
    return $this->indexTime;
  }
  
  public function setProductGroupedResults($productGroupedResults)
  {
    $this->productGroupedResults = $productGroupedResults;
  }
  
  public function getProductGroupedResults()
  {
    return $this->productGroupedResults;
  }
  
  public function setResults($results)
  {
    $this->results = $results;
  }
  
  public function getResults()
  {
    return $this->results;
  }
}


class_alias(GoogleCloudVisionV1p3beta1ProductSearchResults::class, 'Google_Service_Vision_GoogleCloudVisionV1p3beta1ProductSearchResults');
