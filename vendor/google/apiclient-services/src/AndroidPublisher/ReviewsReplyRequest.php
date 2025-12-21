<?php


namespace Google\Service\AndroidPublisher;

class ReviewsReplyRequest extends \Google\Model
{
  
  public $replyText;

  
  public function setReplyText($replyText)
  {
    $this->replyText = $replyText;
  }
  
  public function getReplyText()
  {
    return $this->replyText;
  }
}


class_alias(ReviewsReplyRequest::class, 'Google_Service_AndroidPublisher_ReviewsReplyRequest');
