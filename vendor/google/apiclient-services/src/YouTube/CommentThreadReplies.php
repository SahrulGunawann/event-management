<?php


namespace Google\Service\YouTube;

class CommentThreadReplies extends \Google\Collection
{
  protected $collection_key = 'comments';
  protected $commentsType = Comment::class;
  protected $commentsDataType = 'array';

  
  public function setComments($comments)
  {
    $this->comments = $comments;
  }
  
  public function getComments()
  {
    return $this->comments;
  }
}


class_alias(CommentThreadReplies::class, 'Google_Service_YouTube_CommentThreadReplies');
