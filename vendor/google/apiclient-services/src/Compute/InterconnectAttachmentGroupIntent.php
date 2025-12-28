<?php


namespace Google\Service\Compute;

class InterconnectAttachmentGroupIntent extends \Google\Model
{
  public const AVAILABILITY_SLA_AVAILABILITY_SLA_UNSPECIFIED = 'AVAILABILITY_SLA_UNSPECIFIED';
  public const AVAILABILITY_SLA_NO_SLA = 'NO_SLA';
  public const AVAILABILITY_SLA_PRODUCTION_CRITICAL = 'PRODUCTION_CRITICAL';
  public const AVAILABILITY_SLA_PRODUCTION_NON_CRITICAL = 'PRODUCTION_NON_CRITICAL';
  
  public $availabilitySla;

  
  public function setAvailabilitySla($availabilitySla)
  {
    $this->availabilitySla = $availabilitySla;
  }
  
  public function getAvailabilitySla()
  {
    return $this->availabilitySla;
  }
}


class_alias(InterconnectAttachmentGroupIntent::class, 'Google_Service_Compute_InterconnectAttachmentGroupIntent');
