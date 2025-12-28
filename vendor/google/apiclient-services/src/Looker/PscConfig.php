<?php


namespace Google\Service\Looker;

class PscConfig extends \Google\Collection
{
  protected $collection_key = 'serviceAttachments';
  
  public $allowedVpcs;
  
  public $lookerServiceAttachmentUri;
  protected $serviceAttachmentsType = ServiceAttachment::class;
  protected $serviceAttachmentsDataType = 'array';

  
  public function setAllowedVpcs($allowedVpcs)
  {
    $this->allowedVpcs = $allowedVpcs;
  }
  
  public function getAllowedVpcs()
  {
    return $this->allowedVpcs;
  }
  
  public function setLookerServiceAttachmentUri($lookerServiceAttachmentUri)
  {
    $this->lookerServiceAttachmentUri = $lookerServiceAttachmentUri;
  }
  
  public function getLookerServiceAttachmentUri()
  {
    return $this->lookerServiceAttachmentUri;
  }
  
  public function setServiceAttachments($serviceAttachments)
  {
    $this->serviceAttachments = $serviceAttachments;
  }
  
  public function getServiceAttachments()
  {
    return $this->serviceAttachments;
  }
}


class_alias(PscConfig::class, 'Google_Service_Looker_PscConfig');
