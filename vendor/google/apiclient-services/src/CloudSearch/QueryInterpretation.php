<?php


namespace Google\Service\CloudSearch;

class QueryInterpretation extends \Google\Model
{
  
  public const INTERPRETATION_TYPE_NONE = 'NONE';
  
  public const INTERPRETATION_TYPE_BLEND = 'BLEND';
  
  public const INTERPRETATION_TYPE_REPLACE = 'REPLACE';
  public const REASON_UNSPECIFIED = 'UNSPECIFIED';
  
  public const REASON_QUERY_HAS_NATURAL_LANGUAGE_INTENT = 'QUERY_HAS_NATURAL_LANGUAGE_INTENT';
  
  public const REASON_NOT_ENOUGH_RESULTS_FOUND_FOR_USER_QUERY = 'NOT_ENOUGH_RESULTS_FOUND_FOR_USER_QUERY';
  
  public $interpretationType;
  
  public $interpretedQuery;
  
  public $reason;

  
  public function setInterpretationType($interpretationType)
  {
    $this->interpretationType = $interpretationType;
  }
  
  public function getInterpretationType()
  {
    return $this->interpretationType;
  }
  
  public function setInterpretedQuery($interpretedQuery)
  {
    $this->interpretedQuery = $interpretedQuery;
  }
  
  public function getInterpretedQuery()
  {
    return $this->interpretedQuery;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
}


class_alias(QueryInterpretation::class, 'Google_Service_CloudSearch_QueryInterpretation');
