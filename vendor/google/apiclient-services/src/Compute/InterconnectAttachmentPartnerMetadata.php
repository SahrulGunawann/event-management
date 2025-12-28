<?php


namespace Google\Service\Compute;

class InterconnectAttachmentPartnerMetadata extends \Google\Model
{
  
  public $interconnectName;
  
  public $partnerName;
  
  public $portalUrl;

  
  public function setInterconnectName($interconnectName)
  {
    $this->interconnectName = $interconnectName;
  }
  
  public function getInterconnectName()
  {
    return $this->interconnectName;
  }
  
  public function setPartnerName($partnerName)
  {
    $this->partnerName = $partnerName;
  }
  
  public function getPartnerName()
  {
    return $this->partnerName;
  }
  
  public function setPortalUrl($portalUrl)
  {
    $this->portalUrl = $portalUrl;
  }
  
  public function getPortalUrl()
  {
    return $this->portalUrl;
  }
}


class_alias(InterconnectAttachmentPartnerMetadata::class, 'Google_Service_Compute_InterconnectAttachmentPartnerMetadata');
