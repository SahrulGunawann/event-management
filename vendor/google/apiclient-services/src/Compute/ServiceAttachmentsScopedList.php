<?php


namespace Google\Service\Compute;

class ServiceAttachmentsScopedList extends \Google\Collection
{
  protected $collection_key = 'serviceAttachments';
  protected $serviceAttachmentsType = ServiceAttachment::class;
  protected $serviceAttachmentsDataType = 'array';
  protected $warningType = ServiceAttachmentsScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setServiceAttachments($serviceAttachments)
  {
    $this->serviceAttachments = $serviceAttachments;
  }
  
  public function getServiceAttachments()
  {
    return $this->serviceAttachments;
  }
  
  public function setWarning(ServiceAttachmentsScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(ServiceAttachmentsScopedList::class, 'Google_Service_Compute_ServiceAttachmentsScopedList');
