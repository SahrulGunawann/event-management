<?php


namespace Google\Service\HangoutsChat;

class AttachmentDataRef extends \Google\Model
{
  
  public $attachmentUploadToken;
  
  public $resourceName;

  
  public function setAttachmentUploadToken($attachmentUploadToken)
  {
    $this->attachmentUploadToken = $attachmentUploadToken;
  }
  
  public function getAttachmentUploadToken()
  {
    return $this->attachmentUploadToken;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
}


class_alias(AttachmentDataRef::class, 'Google_Service_HangoutsChat_AttachmentDataRef');
