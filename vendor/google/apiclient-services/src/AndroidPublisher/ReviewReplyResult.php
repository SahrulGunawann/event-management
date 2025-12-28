<?php


namespace Google\Service\AndroidPublisher;

class ReviewReplyResult extends \Google\Model
{
  protected $lastEditedType = Timestamp::class;
  protected $lastEditedDataType = '';
  
  public $replyText;

  
  public function setLastEdited(Timestamp $lastEdited)
  {
    $this->lastEdited = $lastEdited;
  }
  
  public function getLastEdited()
  {
    return $this->lastEdited;
  }
  
  public function setReplyText($replyText)
  {
    $this->replyText = $replyText;
  }
  
  public function getReplyText()
  {
    return $this->replyText;
  }
}


class_alias(ReviewReplyResult::class, 'Google_Service_AndroidPublisher_ReviewReplyResult');
