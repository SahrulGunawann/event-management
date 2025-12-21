<?php


namespace Google\Service\CloudObservability;

class ListTraceScopesResponse extends \Google\Collection
{
  protected $collection_key = 'traceScopes';
  
  public $nextPageToken;
  protected $traceScopesType = TraceScope::class;
  protected $traceScopesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTraceScopes($traceScopes)
  {
    $this->traceScopes = $traceScopes;
  }
  
  public function getTraceScopes()
  {
    return $this->traceScopes;
  }
}


class_alias(ListTraceScopesResponse::class, 'Google_Service_CloudObservability_ListTraceScopesResponse');
