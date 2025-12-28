<?php


namespace Google\Service\Drive;

class CommentList extends \Google\Collection
{
  protected $collection_key = 'comments';
  protected $commentsType = Comment::class;
  protected $commentsDataType = 'array';
  
  public $kind;
  
  public $nextPageToken;

  
  public function setComments($comments)
  {
    $this->comments = $comments;
  }
  
  public function getComments()
  {
    return $this->comments;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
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


class_alias(CommentList::class, 'Google_Service_Drive_CommentList');
