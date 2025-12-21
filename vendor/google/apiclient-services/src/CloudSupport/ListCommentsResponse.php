<?php


namespace Google\Service\CloudSupport;

class ListCommentsResponse extends \Google\Collection
{
  protected $collection_key = 'comments';
  protected $commentsType = Comment::class;
  protected $commentsDataType = 'array';
  
  public $nextPageToken;

  
  public function setComments($comments)
  {
    $this->comments = $comments;
  }
  
  public function getComments()
  {
    return $this->comments;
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


class_alias(ListCommentsResponse::class, 'Google_Service_CloudSupport_ListCommentsResponse');
