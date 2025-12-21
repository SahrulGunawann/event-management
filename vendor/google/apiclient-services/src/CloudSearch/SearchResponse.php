<?php


namespace Google\Service\CloudSearch;

class SearchResponse extends \Google\Collection
{
  protected $collection_key = 'structuredResults';
  protected $debugInfoType = ResponseDebugInfo::class;
  protected $debugInfoDataType = '';
  protected $errorInfoType = ErrorInfo::class;
  protected $errorInfoDataType = '';
  protected $facetResultsType = FacetResult::class;
  protected $facetResultsDataType = 'array';
  
  public $hasMoreResults;
  protected $queryInterpretationType = QueryInterpretation::class;
  protected $queryInterpretationDataType = '';
  
  public $resultCountEstimate;
  
  public $resultCountExact;
  protected $resultCountsType = ResultCounts::class;
  protected $resultCountsDataType = '';
  protected $resultsType = SearchResult::class;
  protected $resultsDataType = 'array';
  protected $spellResultsType = SpellResult::class;
  protected $spellResultsDataType = 'array';
  protected $structuredResultsType = StructuredResult::class;
  protected $structuredResultsDataType = 'array';

  
  public function setDebugInfo(ResponseDebugInfo $debugInfo)
  {
    $this->debugInfo = $debugInfo;
  }
  
  public function getDebugInfo()
  {
    return $this->debugInfo;
  }
  
  public function setErrorInfo(ErrorInfo $errorInfo)
  {
    $this->errorInfo = $errorInfo;
  }
  
  public function getErrorInfo()
  {
    return $this->errorInfo;
  }
  
  public function setFacetResults($facetResults)
  {
    $this->facetResults = $facetResults;
  }
  
  public function getFacetResults()
  {
    return $this->facetResults;
  }
  
  public function setHasMoreResults($hasMoreResults)
  {
    $this->hasMoreResults = $hasMoreResults;
  }
  
  public function getHasMoreResults()
  {
    return $this->hasMoreResults;
  }
  
  public function setQueryInterpretation(QueryInterpretation $queryInterpretation)
  {
    $this->queryInterpretation = $queryInterpretation;
  }
  
  public function getQueryInterpretation()
  {
    return $this->queryInterpretation;
  }
  
  public function setResultCountEstimate($resultCountEstimate)
  {
    $this->resultCountEstimate = $resultCountEstimate;
  }
  
  public function getResultCountEstimate()
  {
    return $this->resultCountEstimate;
  }
  
  public function setResultCountExact($resultCountExact)
  {
    $this->resultCountExact = $resultCountExact;
  }
  
  public function getResultCountExact()
  {
    return $this->resultCountExact;
  }
  
  public function setResultCounts(ResultCounts $resultCounts)
  {
    $this->resultCounts = $resultCounts;
  }
  
  public function getResultCounts()
  {
    return $this->resultCounts;
  }
  
  public function setResults($results)
  {
    $this->results = $results;
  }
  
  public function getResults()
  {
    return $this->results;
  }
  
  public function setSpellResults($spellResults)
  {
    $this->spellResults = $spellResults;
  }
  
  public function getSpellResults()
  {
    return $this->spellResults;
  }
  
  public function setStructuredResults($structuredResults)
  {
    $this->structuredResults = $structuredResults;
  }
  
  public function getStructuredResults()
  {
    return $this->structuredResults;
  }
}


class_alias(SearchResponse::class, 'Google_Service_CloudSearch_SearchResponse');
