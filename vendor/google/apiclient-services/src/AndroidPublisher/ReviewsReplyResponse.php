<?php


namespace Google\Service\AndroidPublisher;

class ReviewsReplyResponse extends \Google\Model
{
  protected $resultType = ReviewReplyResult::class;
  protected $resultDataType = '';

  
  public function setResult(ReviewReplyResult $result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
}


class_alias(ReviewsReplyResponse::class, 'Google_Service_AndroidPublisher_ReviewsReplyResponse');
