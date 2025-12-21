<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaDataConnectorRealtimeSyncConfig extends \Google\Model
{
  
  public $realtimeSyncSecret;
  protected $streamingErrorType = GoogleCloudDiscoveryengineV1alphaDataConnectorRealtimeSyncConfigStreamingError::class;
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
  
  public function setStreamingError(GoogleCloudDiscoveryengineV1alphaDataConnectorRealtimeSyncConfigStreamingError $streamingError)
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


class_alias(GoogleCloudDiscoveryengineV1alphaDataConnectorRealtimeSyncConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaDataConnectorRealtimeSyncConfig');
