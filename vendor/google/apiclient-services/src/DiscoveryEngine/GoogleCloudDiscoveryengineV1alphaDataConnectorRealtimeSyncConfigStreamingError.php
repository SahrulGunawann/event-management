<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaDataConnectorRealtimeSyncConfigStreamingError extends \Google\Model
{
  
  public const STREAMING_ERROR_REASON_STREAMING_ERROR_REASON_UNSPECIFIED = 'STREAMING_ERROR_REASON_UNSPECIFIED';
  
  public const STREAMING_ERROR_REASON_STREAMING_SETUP_ERROR = 'STREAMING_SETUP_ERROR';
  
  public const STREAMING_ERROR_REASON_STREAMING_SYNC_ERROR = 'STREAMING_SYNC_ERROR';
  
  public const STREAMING_ERROR_REASON_INGRESS_ENDPOINT_REQUIRED = 'INGRESS_ENDPOINT_REQUIRED';
  protected $errorType = GoogleRpcStatus::class;
  protected $errorDataType = '';
  
  public $streamingErrorReason;

  
  public function setError(GoogleRpcStatus $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setStreamingErrorReason($streamingErrorReason)
  {
    $this->streamingErrorReason = $streamingErrorReason;
  }
  
  public function getStreamingErrorReason()
  {
    return $this->streamingErrorReason;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaDataConnectorRealtimeSyncConfigStreamingError::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaDataConnectorRealtimeSyncConfigStreamingError');
