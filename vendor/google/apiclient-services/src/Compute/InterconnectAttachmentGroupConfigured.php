<?php


namespace Google\Service\Compute;

class InterconnectAttachmentGroupConfigured extends \Google\Model
{
  protected $availabilitySlaType = InterconnectAttachmentGroupConfiguredAvailabilitySLA::class;
  protected $availabilitySlaDataType = '';

  
  public function setAvailabilitySla(InterconnectAttachmentGroupConfiguredAvailabilitySLA $availabilitySla)
  {
    $this->availabilitySla = $availabilitySla;
  }
  
  public function getAvailabilitySla()
  {
    return $this->availabilitySla;
  }
}


class_alias(InterconnectAttachmentGroupConfigured::class, 'Google_Service_Compute_InterconnectAttachmentGroupConfigured');
