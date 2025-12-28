<?php


namespace Google\Service\Firestore;

class ListDocumentsResponse extends \Google\Collection
{
  protected $collection_key = 'documents';
  protected $documentsType = Document::class;
  protected $documentsDataType = 'array';
  
  public $nextPageToken;

  
  public function setDocuments($documents)
  {
    $this->documents = $documents;
  }
  
  public function getDocuments()
  {
    return $this->documents;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListDocumentsResponse::class, 'Google_Service_Firestore_ListDocumentsResponse');
