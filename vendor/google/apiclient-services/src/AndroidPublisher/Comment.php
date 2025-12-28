<?php


namespace Google\Service\AndroidPublisher;

class Comment extends \Google\Model
{
  protected $developerCommentType = DeveloperComment::class;
  protected $developerCommentDataType = '';
  protected $userCommentType = UserComment::class;
  protected $userCommentDataType = '';

  
  public function setDeveloperComment(DeveloperComment $developerComment)
  {
    $this->developerComment = $developerComment;
  }
  
  public function getDeveloperComment()
  {
    return $this->developerComment;
  }
  
  public function setUserComment(UserComment $userComment)
  {
    $this->userComment = $userComment;
  }
  
  public function getUserComment()
  {
    return $this->userComment;
  }
}


class_alias(Comment::class, 'Google_Service_AndroidPublisher_Comment');
