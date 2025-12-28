<?php


namespace Google\Service\CloudHealthcare;

class EvaluateUserConsentsResponse extends \Google\Collection
{
  protected $collection_key = 'results';
  
  public $nextPageToken;
  protected $resultsType = Result::class;
  protected $resultsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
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


class_alias(EvaluateUserConsentsResponse::class, 'Google_Service_CloudHealthcare_EvaluateUserConsentsResponse');
