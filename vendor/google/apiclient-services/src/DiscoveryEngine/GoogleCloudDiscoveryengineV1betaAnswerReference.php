<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaAnswerReference extends \Google\Model
{
  protected $chunkInfoType = GoogleCloudDiscoveryengineV1betaAnswerReferenceChunkInfo::class;
  protected $chunkInfoDataType = '';
  protected $unstructuredDocumentInfoType = GoogleCloudDiscoveryengineV1betaAnswerReferenceUnstructuredDocumentInfo::class;
  protected $unstructuredDocumentInfoDataType = '';

  
  public function setChunkInfo(GoogleCloudDiscoveryengineV1betaAnswerReferenceChunkInfo $chunkInfo)
  {
    $this->chunkInfo = $chunkInfo;
  }
  
  public function getChunkInfo()
  {
    return $this->chunkInfo;
  }
  
  public function setUnstructuredDocumentInfo(GoogleCloudDiscoveryengineV1betaAnswerReferenceUnstructuredDocumentInfo $unstructuredDocumentInfo)
  {
    $this->unstructuredDocumentInfo = $unstructuredDocumentInfo;
  }
  
  public function getUnstructuredDocumentInfo()
  {
    return $this->unstructuredDocumentInfo;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaAnswerReference::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaAnswerReference');
