<?php


namespace Google\Service\CloudSearch;

class SourceResultCount extends \Google\Model
{
  
  public $hasMoreResults;
  
  public $resultCountEstimate;
  
  public $resultCountExact;
  protected $sourceType = Source::class;
  protected $sourceDataType = '';

  
  public function setHasMoreResults($hasMoreResults)
  {
    $this->hasMoreResults = $hasMoreResults;
  }
  
  public function getHasMoreResults()
  {
    return $this->hasMoreResults;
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
  
  public function setSource(Source $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(SourceResultCount::class, 'Google_Service_CloudSearch_SourceResultCount');
