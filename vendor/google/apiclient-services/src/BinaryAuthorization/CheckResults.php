<?php


namespace Google\Service\BinaryAuthorization;

class CheckResults extends \Google\Collection
{
  protected $collection_key = 'results';
  protected $resultsType = CheckResult::class;
  protected $resultsDataType = 'array';

  
  public function setResults($results)
  {
    $this->results = $results;
  }
  
  public function getResults()
  {
    return $this->results;
  }
}


class_alias(CheckResults::class, 'Google_Service_BinaryAuthorization_CheckResults');
