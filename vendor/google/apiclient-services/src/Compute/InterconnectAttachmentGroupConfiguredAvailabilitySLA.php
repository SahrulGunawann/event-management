<?php


namespace Google\Service\Compute;

class InterconnectAttachmentGroupConfiguredAvailabilitySLA extends \Google\Collection
{
  public const EFFECTIVE_SLA_EFFECTIVE_SLA_UNSPECIFIED = 'EFFECTIVE_SLA_UNSPECIFIED';
  public const EFFECTIVE_SLA_NO_SLA = 'NO_SLA';
  public const EFFECTIVE_SLA_PRODUCTION_CRITICAL = 'PRODUCTION_CRITICAL';
  public const EFFECTIVE_SLA_PRODUCTION_NON_CRITICAL = 'PRODUCTION_NON_CRITICAL';
  protected $collection_key = 'intendedSlaBlockers';
  
  public $effectiveSla;
  protected $intendedSlaBlockersType = InterconnectAttachmentGroupConfiguredAvailabilitySLAIntendedSlaBlockers::class;
  protected $intendedSlaBlockersDataType = 'array';

  
  public function setEffectiveSla($effectiveSla)
  {
    $this->effectiveSla = $effectiveSla;
  }
  
  public function getEffectiveSla()
  {
    return $this->effectiveSla;
  }
  
  public function setIntendedSlaBlockers($intendedSlaBlockers)
  {
    $this->intendedSlaBlockers = $intendedSlaBlockers;
  }
  
  public function getIntendedSlaBlockers()
  {
    return $this->intendedSlaBlockers;
  }
}


class_alias(InterconnectAttachmentGroupConfiguredAvailabilitySLA::class, 'Google_Service_Compute_InterconnectAttachmentGroupConfiguredAvailabilitySLA');
