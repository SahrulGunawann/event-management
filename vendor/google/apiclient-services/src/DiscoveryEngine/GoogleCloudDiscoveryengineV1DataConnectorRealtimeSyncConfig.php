<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1DataConnectorRealtimeSyncConfig extends \Google\Model
{
  
  public $realtimeSyncSecret;
  protected $streamingErrorType = GoogleCloudDiscoveryengineV1DataConnectorRealtimeSyncConfigStreamingError::class;
  protected $streamingErrorDataType = '';
  
  public $webhookUri;

  
  public function setRealtimeSyncSecret($realtimeSyncSecret)
  {
    $this->realtimeSyncSecret = $realtimeSyncSecret;
  }
  
  public function getRealtimeSyncSecret()
  {
    return $this->realtimeSyncSecret;
  }
  
  public function setStreamingError(GoogleCloudDiscoveryengineV1DataConnectorRealtimeSyncConfigStreamingError $streamingError)
  {
    $this->streamingError = $streamingError;
  }
  
  public function getStreamingError()
  {
    return $this->streamingError;
  }
  
  public function setWebhookUri($webhookUri)
  {
    $this->webhookUri = $webhookUri;
  }
  
  public function getWebhookUri()
  {
    return $this->webhookUri;
  }
}


class_alias(GoogleCloudDiscoveryengineV1DataConnectorRealtimeSyncConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1DataConnectorRealtimeSyncConfig');
