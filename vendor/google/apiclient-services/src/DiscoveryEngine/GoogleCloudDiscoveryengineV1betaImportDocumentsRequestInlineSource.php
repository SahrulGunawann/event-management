<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaImportDocumentsRequestInlineSource extends \Google\Collection
{
  protected $collection_key = 'documents';
  protected $documentsType = GoogleCloudDiscoveryengineV1betaDocument::class;
  protected $documentsDataType = 'array';

  
  public function setDocuments($documents)
  {
    $this->documents = $documents;
  }
  
  public function getDocuments()
  {
    return $this->documents;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaImportDocumentsRequestInlineSource::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaImportDocumentsRequestInlineSource');
