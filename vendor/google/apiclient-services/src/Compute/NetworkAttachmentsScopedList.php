<?php


namespace Google\Service\Compute;

class NetworkAttachmentsScopedList extends \Google\Collection
{
  protected $collection_key = 'networkAttachments';
  protected $networkAttachmentsType = NetworkAttachment::class;
  protected $networkAttachmentsDataType = 'array';
  protected $warningType = NetworkAttachmentsScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setNetworkAttachments($networkAttachments)
  {
    $this->networkAttachments = $networkAttachments;
  }
  
  public function getNetworkAttachments()
  {
    return $this->networkAttachments;
  }
  
  public function setWarning(NetworkAttachmentsScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(NetworkAttachmentsScopedList::class, 'Google_Service_Compute_NetworkAttachmentsScopedList');
