<?php


namespace Google\Service\Firestore;

class ListenResponse extends \Google\Model
{
  protected $documentChangeType = DocumentChange::class;
  protected $documentChangeDataType = '';
  protected $documentDeleteType = DocumentDelete::class;
  protected $documentDeleteDataType = '';
  protected $documentRemoveType = DocumentRemove::class;
  protected $documentRemoveDataType = '';
  protected $filterType = ExistenceFilter::class;
  protected $filterDataType = '';
  protected $targetChangeType = TargetChange::class;
  protected $targetChangeDataType = '';

  
  public function setDocumentChange(DocumentChange $documentChange)
  {
    $this->documentChange = $documentChange;
  }
  
  public function getDocumentChange()
  {
    return $this->documentChange;
  }
  
  public function setDocumentDelete(DocumentDelete $documentDelete)
  {
    $this->documentDelete = $documentDelete;
  }
  
  public function getDocumentDelete()
  {
    return $this->documentDelete;
  }
  
  public function setDocumentRemove(DocumentRemove $documentRemove)
  {
    $this->documentRemove = $documentRemove;
  }
  
  public function getDocumentRemove()
  {
    return $this->documentRemove;
  }
  
  public function setFilter(ExistenceFilter $filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setTargetChange(TargetChange $targetChange)
  {
    $this->targetChange = $targetChange;
  }
  
  public function getTargetChange()
  {
    return $this->targetChange;
  }
}


class_alias(ListenResponse::class, 'Google_Service_Firestore_ListenResponse');
