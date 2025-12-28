<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1BatchGetDocumentsMetadataResponse extends \Google\Collection
{
  protected $collection_key = 'documentsMetadata';
  protected $documentsMetadataType = GoogleCloudDiscoveryengineV1BatchGetDocumentsMetadataResponseDocumentMetadata::class;
  protected $documentsMetadataDataType = 'array';

  
  public function setDocumentsMetadata($documentsMetadata)
  {
    $this->documentsMetadata = $documentsMetadata;
  }
  
  public function getDocumentsMetadata()
  {
    return $this->documentsMetadata;
  }
}


class_alias(GoogleCloudDiscoveryengineV1BatchGetDocumentsMetadataResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1BatchGetDocumentsMetadataResponse');
