<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListTraceConfigOverridesResponse extends \Google\Collection
{
  protected $collection_key = 'traceConfigOverrides';
  
  public $nextPageToken;
  protected $traceConfigOverridesType = GoogleCloudApigeeV1TraceConfigOverride::class;
  protected $traceConfigOverridesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTraceConfigOverrides($traceConfigOverrides)
  {
    $this->traceConfigOverrides = $traceConfigOverrides;
  }
  
  public function getTraceConfigOverrides()
  {
    return $this->traceConfigOverrides;
  }
}


class_alias(GoogleCloudApigeeV1ListTraceConfigOverridesResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListTraceConfigOverridesResponse');
