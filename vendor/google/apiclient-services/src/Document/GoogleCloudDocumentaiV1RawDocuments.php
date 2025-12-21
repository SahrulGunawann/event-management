<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1RawDocuments extends \Google\Collection
{
  protected $collection_key = 'documents';
  protected $documentsType = GoogleCloudDocumentaiV1RawDocument::class;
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


class_alias(GoogleCloudDocumentaiV1RawDocuments::class, 'Google_Service_Document_GoogleCloudDocumentaiV1RawDocuments');
