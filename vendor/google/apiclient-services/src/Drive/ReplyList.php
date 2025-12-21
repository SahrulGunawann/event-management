<?php


namespace Google\Service\Drive;

class ReplyList extends \Google\Collection
{
  protected $collection_key = 'replies';
  
  public $kind;
  
  public $nextPageToken;
  protected $repliesType = Reply::class;
  protected $repliesDataType = 'array';

  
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
  
  public function setReplies($replies)
  {
    $this->replies = $replies;
  }
  
  public function getReplies()
  {
    return $this->replies;
  }
}


class_alias(ReplyList::class, 'Google_Service_Drive_ReplyList');
