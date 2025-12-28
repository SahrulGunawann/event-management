<?php


namespace Google\Service\Firestore;

class DocumentChange extends \Google\Collection
{
  protected $collection_key = 'targetIds';
  protected $documentType = Document::class;
  protected $documentDataType = '';
  
  public $removedTargetIds;
  
  public $targetIds;

  
  public function setDocument(Document $document)
  {
    $this->document = $document;
  }
  
  public function getDocument()
  {
    return $this->document;
  }
  
  public function setRemovedTargetIds($removedTargetIds)
  {
    $this->removedTargetIds = $removedTargetIds;
  }
  
  public function getRemovedTargetIds()
  {
    return $this->removedTargetIds;
  }
  
  public function setTargetIds($targetIds)
  {
    $this->targetIds = $targetIds;
  }
  
  public function getTargetIds()
  {
    return $this->targetIds;
  }
}


class_alias(DocumentChange::class, 'Google_Service_Firestore_DocumentChange');
