<?php


namespace Google\Service\Firestore;

class DocumentsTarget extends \Google\Collection
{
  protected $collection_key = 'documents';
  
  public $documents;

  
  public function setDocuments($documents)
  {
    $this->documents = $documents;
  }
  
  public function getDocuments()
  {
    return $this->documents;
  }
}


class_alias(DocumentsTarget::class, 'Google_Service_Firestore_DocumentsTarget');
