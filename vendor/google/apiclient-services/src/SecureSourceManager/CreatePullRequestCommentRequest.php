<?php


namespace Google\Service\SecureSourceManager;

class CreatePullRequestCommentRequest extends \Google\Model
{
  
  public $parent;
  protected $pullRequestCommentType = PullRequestComment::class;
  protected $pullRequestCommentDataType = '';

  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setPullRequestComment(PullRequestComment $pullRequestComment)
  {
    $this->pullRequestComment = $pullRequestComment;
  }
  
  public function getPullRequestComment()
  {
    return $this->pullRequestComment;
  }
}


class_alias(CreatePullRequestCommentRequest::class, 'Google_Service_SecureSourceManager_CreatePullRequestCommentRequest');
