<?php


namespace Google\Service\Docs;

class BatchUpdateDocumentResponse extends \Google\Collection
{
  protected $collection_key = 'replies';
  
  public $documentId;
  protected $repliesType = Response::class;
  protected $repliesDataType = 'array';
  protected $writeControlType = WriteControl::class;
  protected $writeControlDataType = '';

  
  public function setDocumentId($documentId)
  {
    $this->documentId = $documentId;
  }
  
  public function getDocumentId()
  {
    return $this->documentId;
  }
  
  public function setReplies($replies)
  {
    $this->replies = $replies;
  }
  
  public function getReplies()
  {
    return $this->replies;
  }
  
  public function setWriteControl(WriteControl $writeControl)
  {
    $this->writeControl = $writeControl;
  }
  
  public function getWriteControl()
  {
    return $this->writeControl;
  }
}


class_alias(BatchUpdateDocumentResponse::class, 'Google_Service_Docs_BatchUpdateDocumentResponse');
