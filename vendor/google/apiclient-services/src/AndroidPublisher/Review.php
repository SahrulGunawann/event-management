<?php


namespace Google\Service\AndroidPublisher;

class Review extends \Google\Collection
{
  protected $collection_key = 'comments';
  
  public $authorName;
  protected $commentsType = Comment::class;
  protected $commentsDataType = 'array';
  
  public $reviewId;

  
  public function setAuthorName($authorName)
  {
    $this->authorName = $authorName;
  }
  
  public function getAuthorName()
  {
    return $this->authorName;
  }
  
  public function setComments($comments)
  {
    $this->comments = $comments;
  }
  
  public function getComments()
  {
    return $this->comments;
  }
  
  public function setReviewId($reviewId)
  {
    $this->reviewId = $reviewId;
  }
  
  public function getReviewId()
  {
    return $this->reviewId;
  }
}


class_alias(Review::class, 'Google_Service_AndroidPublisher_Review');
