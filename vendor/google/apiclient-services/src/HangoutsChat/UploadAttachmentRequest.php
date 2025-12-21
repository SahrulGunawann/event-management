<?php


namespace Google\Service\HangoutsChat;

class UploadAttachmentRequest extends \Google\Model
{
  
  public $filename;

  
  public function setFilename($filename)
  {
    $this->filename = $filename;
  }
  
  public function getFilename()
  {
    return $this->filename;
  }
}


class_alias(UploadAttachmentRequest::class, 'Google_Service_HangoutsChat_UploadAttachmentRequest');
