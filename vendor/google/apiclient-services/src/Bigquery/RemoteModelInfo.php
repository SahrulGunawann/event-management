<?php


namespace Google\Service\Bigquery;

class RemoteModelInfo extends \Google\Model
{
  
  public const REMOTE_SERVICE_TYPE_REMOTE_SERVICE_TYPE_UNSPECIFIED = 'REMOTE_SERVICE_TYPE_UNSPECIFIED';
  
  public const REMOTE_SERVICE_TYPE_CLOUD_AI_TRANSLATE_V3 = 'CLOUD_AI_TRANSLATE_V3';
  
  public const REMOTE_SERVICE_TYPE_CLOUD_AI_VISION_V1 = 'CLOUD_AI_VISION_V1';
  
  public const REMOTE_SERVICE_TYPE_CLOUD_AI_NATURAL_LANGUAGE_V1 = 'CLOUD_AI_NATURAL_LANGUAGE_V1';
  
  public const REMOTE_SERVICE_TYPE_CLOUD_AI_SPEECH_TO_TEXT_V2 = 'CLOUD_AI_SPEECH_TO_TEXT_V2';
  
  public $connection;
  
  public $endpoint;
  
  public $maxBatchingRows;
  
  public $remoteModelVersion;
  
  public $remoteServiceType;
  
  public $speechRecognizer;

  
  public function setConnection($connection)
  {
    $this->connection = $connection;
  }
  
  public function getConnection()
  {
    return $this->connection;
  }
  
  public function setEndpoint($endpoint)
  {
    $this->endpoint = $endpoint;
  }
  
  public function getEndpoint()
  {
    return $this->endpoint;
  }
  
  public function setMaxBatchingRows($maxBatchingRows)
  {
    $this->maxBatchingRows = $maxBatchingRows;
  }
  
  public function getMaxBatchingRows()
  {
    return $this->maxBatchingRows;
  }
  
  public function setRemoteModelVersion($remoteModelVersion)
  {
    $this->remoteModelVersion = $remoteModelVersion;
  }
  
  public function getRemoteModelVersion()
  {
    return $this->remoteModelVersion;
  }
  
  public function setRemoteServiceType($remoteServiceType)
  {
    $this->remoteServiceType = $remoteServiceType;
  }
  
  public function getRemoteServiceType()
  {
    return $this->remoteServiceType;
  }
  
  public function setSpeechRecognizer($speechRecognizer)
  {
    $this->speechRecognizer = $speechRecognizer;
  }
  
  public function getSpeechRecognizer()
  {
    return $this->speechRecognizer;
  }
}


class_alias(RemoteModelInfo::class, 'Google_Service_Bigquery_RemoteModelInfo');
