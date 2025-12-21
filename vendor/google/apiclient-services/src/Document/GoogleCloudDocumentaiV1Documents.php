<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1Documents extends \Google\Collection
{
  protected $collection_key = 'documents';
  protected $documentsType = GoogleCloudDocumentaiV1Document::class;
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


class_alias(GoogleCloudDocumentaiV1Documents::class, 'Google_Service_Document_GoogleCloudDocumentaiV1Documents');
