<?php


namespace Google\Service\CivicInfo;

class DivisionSearchResponse extends \Google\Collection
{
  protected $collection_key = 'results';
  
  public $kind;
  protected $resultsType = DivisionSearchResult::class;
  protected $resultsDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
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


class_alias(DivisionSearchResponse::class, 'Google_Service_CivicInfo_DivisionSearchResponse');
