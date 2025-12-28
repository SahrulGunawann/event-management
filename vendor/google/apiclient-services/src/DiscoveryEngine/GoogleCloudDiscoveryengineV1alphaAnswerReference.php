<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaAnswerReference extends \Google\Model
{
  protected $chunkInfoType = GoogleCloudDiscoveryengineV1alphaAnswerReferenceChunkInfo::class;
  protected $chunkInfoDataType = '';
  protected $structuredDocumentInfoType = GoogleCloudDiscoveryengineV1alphaAnswerReferenceStructuredDocumentInfo::class;
  protected $structuredDocumentInfoDataType = '';
  protected $unstructuredDocumentInfoType = GoogleCloudDiscoveryengineV1alphaAnswerReferenceUnstructuredDocumentInfo::class;
  protected $unstructuredDocumentInfoDataType = '';

  
  public function setChunkInfo(GoogleCloudDiscoveryengineV1alphaAnswerReferenceChunkInfo $chunkInfo)
  {
    $this->chunkInfo = $chunkInfo;
  }
  
  public function getChunkInfo()
  {
    return $this->chunkInfo;
  }
  
  public function setStructuredDocumentInfo(GoogleCloudDiscoveryengineV1alphaAnswerReferenceStructuredDocumentInfo $structuredDocumentInfo)
  {
    $this->structuredDocumentInfo = $structuredDocumentInfo;
  }
  
  public function getStructuredDocumentInfo()
  {
    return $this->structuredDocumentInfo;
  }
  
  public function setUnstructuredDocumentInfo(GoogleCloudDiscoveryengineV1alphaAnswerReferenceUnstructuredDocumentInfo $unstructuredDocumentInfo)
  {
    $this->unstructuredDocumentInfo = $unstructuredDocumentInfo;
  }
  
  public function getUnstructuredDocumentInfo()
  {
    return $this->unstructuredDocumentInfo;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaAnswerReference::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaAnswerReference');
