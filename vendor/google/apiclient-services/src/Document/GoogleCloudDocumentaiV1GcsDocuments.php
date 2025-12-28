<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1GcsDocuments extends \Google\Collection
{
  protected $collection_key = 'documents';
  protected $documentsType = GoogleCloudDocumentaiV1GcsDocument::class;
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


class_alias(GoogleCloudDocumentaiV1GcsDocuments::class, 'Google_Service_Document_GoogleCloudDocumentaiV1GcsDocuments');
