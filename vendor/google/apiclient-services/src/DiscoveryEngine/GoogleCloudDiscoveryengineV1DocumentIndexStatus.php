<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1DocumentIndexStatus extends \Google\Collection
{
  protected $collection_key = 'errorSamples';
  protected $errorSamplesType = GoogleRpcStatus::class;
  protected $errorSamplesDataType = 'array';
  
  public $indexTime;
  
  public $pendingMessage;

  
  public function setErrorSamples($errorSamples)
  {
    $this->errorSamples = $errorSamples;
  }
  
  public function getErrorSamples()
  {
    return $this->errorSamples;
  }
  
  public function setIndexTime($indexTime)
  {
    $this->indexTime = $indexTime;
  }
  
  public function getIndexTime()
  {
    return $this->indexTime;
  }
  
  public function setPendingMessage($pendingMessage)
  {
    $this->pendingMessage = $pendingMessage;
  }
  
  public function getPendingMessage()
  {
    return $this->pendingMessage;
  }
}


class_alias(GoogleCloudDiscoveryengineV1DocumentIndexStatus::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1DocumentIndexStatus');
