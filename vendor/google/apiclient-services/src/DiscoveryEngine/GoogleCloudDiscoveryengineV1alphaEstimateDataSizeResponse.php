<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaEstimateDataSizeResponse extends \Google\Model
{
  
  public $dataSizeBytes;
  
  public $documentCount;

  
  public function setDataSizeBytes($dataSizeBytes)
  {
    $this->dataSizeBytes = $dataSizeBytes;
  }
  
  public function getDataSizeBytes()
  {
    return $this->dataSizeBytes;
  }
  
  public function setDocumentCount($documentCount)
  {
    $this->documentCount = $documentCount;
  }
  
  public function getDocumentCount()
  {
    return $this->documentCount;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaEstimateDataSizeResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaEstimateDataSizeResponse');
