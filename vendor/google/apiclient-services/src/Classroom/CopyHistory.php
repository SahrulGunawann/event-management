<?php


namespace Google\Service\Classroom;

class CopyHistory extends \Google\Model
{
  
  public $attachmentId;
  
  public $courseId;
  
  public $itemId;
  
  public $postId;

  
  public function setAttachmentId($attachmentId)
  {
    $this->attachmentId = $attachmentId;
  }
  
  public function getAttachmentId()
  {
    return $this->attachmentId;
  }
  
  public function setCourseId($courseId)
  {
    $this->courseId = $courseId;
  }
  
  public function getCourseId()
  {
    return $this->courseId;
  }
  
  public function setItemId($itemId)
  {
    $this->itemId = $itemId;
  }
  
  public function getItemId()
  {
    return $this->itemId;
  }
  
  public function setPostId($postId)
  {
    $this->postId = $postId;
  }
  
  public function getPostId()
  {
    return $this->postId;
  }
}


class_alias(CopyHistory::class, 'Google_Service_Classroom_CopyHistory');
