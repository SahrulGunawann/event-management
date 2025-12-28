<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1LookupRuntimeProjectAttachmentResponse extends \Google\Model
{
  protected $runtimeProjectAttachmentType = GoogleCloudApihubV1RuntimeProjectAttachment::class;
  protected $runtimeProjectAttachmentDataType = '';

  
  public function setRuntimeProjectAttachment(GoogleCloudApihubV1RuntimeProjectAttachment $runtimeProjectAttachment)
  {
    $this->runtimeProjectAttachment = $runtimeProjectAttachment;
  }
  
  public function getRuntimeProjectAttachment()
  {
    return $this->runtimeProjectAttachment;
  }
}


class_alias(GoogleCloudApihubV1LookupRuntimeProjectAttachmentResponse::class, 'Google_Service_APIhub_GoogleCloudApihubV1LookupRuntimeProjectAttachmentResponse');
