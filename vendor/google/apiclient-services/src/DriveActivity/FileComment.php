<?php


namespace Google\Service\DriveActivity;

class FileComment extends \Google\Model
{
  
  public $legacyCommentId;
  
  public $legacyDiscussionId;
  
  public $linkToDiscussion;
  protected $parentType = DriveItem::class;
  protected $parentDataType = '';

  
  public function setLegacyCommentId($legacyCommentId)
  {
    $this->legacyCommentId = $legacyCommentId;
  }
  
  public function getLegacyCommentId()
  {
    return $this->legacyCommentId;
  }
  
  public function setLegacyDiscussionId($legacyDiscussionId)
  {
    $this->legacyDiscussionId = $legacyDiscussionId;
  }
  
  public function getLegacyDiscussionId()
  {
    return $this->legacyDiscussionId;
  }
  
  public function setLinkToDiscussion($linkToDiscussion)
  {
    $this->linkToDiscussion = $linkToDiscussion;
  }
  
  public function getLinkToDiscussion()
  {
    return $this->linkToDiscussion;
  }
  
  public function setParent(DriveItem $parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
}


class_alias(FileComment::class, 'Google_Service_DriveActivity_FileComment');
