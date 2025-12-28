<?php


namespace Google\Service\BinaryAuthorization;

class EvaluateGkePolicyResponse extends \Google\Collection
{
  
  public const VERDICT_VERDICT_UNSPECIFIED = 'VERDICT_UNSPECIFIED';
  
  public const VERDICT_CONFORMANT = 'CONFORMANT';
  
  public const VERDICT_NON_CONFORMANT = 'NON_CONFORMANT';
  
  public const VERDICT_ERROR = 'ERROR';
  protected $collection_key = 'results';
  protected $resultsType = PodResult::class;
  protected $resultsDataType = 'array';
  
  public $verdict;

  
  public function setResults($results)
  {
    $this->results = $results;
  }
  
  public function getResults()
  {
    return $this->results;
  }
  
  public function setVerdict($verdict)
  {
    $this->verdict = $verdict;
  }
  
  public function getVerdict()
  {
    return $this->verdict;
  }
}


class_alias(EvaluateGkePolicyResponse::class, 'Google_Service_BinaryAuthorization_EvaluateGkePolicyResponse');
