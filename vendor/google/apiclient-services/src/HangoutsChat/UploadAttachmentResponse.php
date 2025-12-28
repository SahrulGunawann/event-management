<?php


namespace Google\Service\HangoutsChat;

class UploadAttachmentResponse extends \Google\Model
{
  protected $attachmentDataRefType = AttachmentDataRef::class;
  protected $attachmentDataRefDataType = '';

  
  public function setAttachmentDataRef(AttachmentDataRef $attachmentDataRef)
  {
    $this->attachmentDataRef = $attachmentDataRef;
  }
  
  public function getAttachmentDataRef()
  {
    return $this->attachmentDataRef;
  }
}


class_alias(UploadAttachmentResponse::class, 'Google_Service_HangoutsChat_UploadAttachmentResponse');
