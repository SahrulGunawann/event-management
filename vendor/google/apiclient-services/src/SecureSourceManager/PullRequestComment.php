<?php


namespace Google\Service\SecureSourceManager;

class PullRequestComment extends \Google\Model
{
  protected $codeType = Code::class;
  protected $codeDataType = '';
  protected $commentType = Comment::class;
  protected $commentDataType = '';
  
  public $createTime;
  
  public $name;
  protected $reviewType = Review::class;
  protected $reviewDataType = '';
  
  public $updateTime;

  
  public function setCode(Code $code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setComment(Comment $comment)
  {
    $this->comment = $comment;
  }
  
  public function getComment()
  {
    return $this->comment;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setReview(Review $review)
  {
    $this->review = $review;
  }
  
  public function getReview()
  {
    return $this->review;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(PullRequestComment::class, 'Google_Service_SecureSourceManager_PullRequestComment');
