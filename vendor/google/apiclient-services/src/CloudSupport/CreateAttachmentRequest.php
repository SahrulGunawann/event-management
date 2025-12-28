<?php


namespace Google\Service\CloudSupport;

class CreateAttachmentRequest extends \Google\Model
{
  protected $attachmentType = Attachment::class;
  protected $attachmentDataType = '';

  
  public function setAttachment(Attachment $attachment)
  {
    $this->attachment = $attachment;
  }
  
  public function getAttachment()
  {
    return $this->attachment;
  }
}


class_alias(CreateAttachmentRequest::class, 'Google_Service_CloudSupport_CreateAttachmentRequest');
