<?php


namespace Google\Service\Slides;

class BatchUpdatePresentationResponse extends \Google\Collection
{
  protected $collection_key = 'replies';
  
  public $presentationId;
  protected $repliesType = Response::class;
  protected $repliesDataType = 'array';
  protected $writeControlType = WriteControl::class;
  protected $writeControlDataType = '';

  
  public function setPresentationId($presentationId)
  {
    $this->presentationId = $presentationId;
  }
  
  public function getPresentationId()
  {
    return $this->presentationId;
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


class_alias(BatchUpdatePresentationResponse::class, 'Google_Service_Slides_BatchUpdatePresentationResponse');
