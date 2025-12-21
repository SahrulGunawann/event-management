<?php


namespace Google\Service\Compute;

class InterconnectAttachmentsScopedList extends \Google\Collection
{
  protected $collection_key = 'interconnectAttachments';
  protected $interconnectAttachmentsType = InterconnectAttachment::class;
  protected $interconnectAttachmentsDataType = 'array';
  protected $warningType = InterconnectAttachmentsScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setInterconnectAttachments($interconnectAttachments)
  {
    $this->interconnectAttachments = $interconnectAttachments;
  }
  
  public function getInterconnectAttachments()
  {
    return $this->interconnectAttachments;
  }
  
  public function setWarning(InterconnectAttachmentsScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(InterconnectAttachmentsScopedList::class, 'Google_Service_Compute_InterconnectAttachmentsScopedList');
