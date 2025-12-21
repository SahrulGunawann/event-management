<?php


namespace Google\Service\Vision;

class ProductSearchResults extends \Google\Collection
{
  protected $collection_key = 'results';
  
  public $indexTime;
  protected $productGroupedResultsType = GroupedResult::class;
  protected $productGroupedResultsDataType = 'array';
  protected $resultsType = Result::class;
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


class_alias(ProductSearchResults::class, 'Google_Service_Vision_ProductSearchResults');
