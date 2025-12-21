<?php


namespace Google\Service\AppHub;

class LookupServiceProjectAttachmentResponse extends \Google\Model
{
  protected $serviceProjectAttachmentType = ServiceProjectAttachment::class;
  protected $serviceProjectAttachmentDataType = '';

  
  public function setServiceProjectAttachment(ServiceProjectAttachment $serviceProjectAttachment)
  {
    $this->serviceProjectAttachment = $serviceProjectAttachment;
  }
  
  public function getServiceProjectAttachment()
  {
    return $this->serviceProjectAttachment;
  }
}


class_alias(LookupServiceProjectAttachmentResponse::class, 'Google_Service_AppHub_LookupServiceProjectAttachmentResponse');
