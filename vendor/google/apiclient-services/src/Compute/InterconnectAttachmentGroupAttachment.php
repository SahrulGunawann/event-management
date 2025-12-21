<?php


namespace Google\Service\Compute;

class InterconnectAttachmentGroupAttachment extends \Google\Model
{
  
  public $attachment;

  
  public function setAttachment($attachment)
  {
    $this->attachment = $attachment;
  }
  
  public function getAttachment()
  {
    return $this->attachment;
  }
}


class_alias(InterconnectAttachmentGroupAttachment::class, 'Google_Service_Compute_InterconnectAttachmentGroupAttachment');
