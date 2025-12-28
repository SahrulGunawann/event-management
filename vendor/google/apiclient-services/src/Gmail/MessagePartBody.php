<?php


namespace Google\Service\Gmail;

class MessagePartBody extends \Google\Model
{
  
  public $attachmentId;
  
  public $data;
  
  public $size;

  
  public function setAttachmentId($attachmentId)
  {
    $this->attachmentId = $attachmentId;
  }
  
  public function getAttachmentId()
  {
    return $this->attachmentId;
  }
  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setSize($size)
  {
    $this->size = $size;
  }
  
  public function getSize()
  {
    return $this->size;
  }
}


class_alias(MessagePartBody::class, 'Google_Service_Gmail_MessagePartBody');
