<?php


namespace Google\Service\YouTube;

class CommentThreadSnippet extends \Google\Model
{
  
  public $canReply;
  
  public $channelId;
  
  public $isPublic;
  
  public $postId;
  protected $topLevelCommentType = Comment::class;
  protected $topLevelCommentDataType = '';
  
  public $totalReplyCount;
  
  public $videoId;

  
  public function setCanReply($canReply)
  {
    $this->canReply = $canReply;
  }
  
  public function getCanReply()
  {
    return $this->canReply;
  }
  
  public function setChannelId($channelId)
  {
    $this->channelId = $channelId;
  }
  
  public function getChannelId()
  {
    return $this->channelId;
  }
  
  public function setIsPublic($isPublic)
  {
    $this->isPublic = $isPublic;
  }
  
  public function getIsPublic()
  {
    return $this->isPublic;
  }
  
  public function setPostId($postId)
  {
    $this->postId = $postId;
  }
  
  public function getPostId()
  {
    return $this->postId;
  }
  
  public function setTopLevelComment(Comment $topLevelComment)
  {
    $this->topLevelComment = $topLevelComment;
  }
  
  public function getTopLevelComment()
  {
    return $this->topLevelComment;
  }
  
  public function setTotalReplyCount($totalReplyCount)
  {
    $this->totalReplyCount = $totalReplyCount;
  }
  
  public function getTotalReplyCount()
  {
    return $this->totalReplyCount;
  }
  
  public function setVideoId($videoId)
  {
    $this->videoId = $videoId;
  }
  
  public function getVideoId()
  {
    return $this->videoId;
  }
}


class_alias(CommentThreadSnippet::class, 'Google_Service_YouTube_CommentThreadSnippet');
