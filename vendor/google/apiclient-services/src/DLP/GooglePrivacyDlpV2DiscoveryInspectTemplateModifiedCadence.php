<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DiscoveryInspectTemplateModifiedCadence extends \Google\Model
{
  
  public const FREQUENCY_UPDATE_FREQUENCY_UNSPECIFIED = 'UPDATE_FREQUENCY_UNSPECIFIED';
  
  public const FREQUENCY_UPDATE_FREQUENCY_NEVER = 'UPDATE_FREQUENCY_NEVER';
  
  public const FREQUENCY_UPDATE_FREQUENCY_DAILY = 'UPDATE_FREQUENCY_DAILY';
  
  public const FREQUENCY_UPDATE_FREQUENCY_MONTHLY = 'UPDATE_FREQUENCY_MONTHLY';
  
  public $frequency;

  
  public function setFrequency($frequency)
  {
    $this->frequency = $frequency;
  }
  
  public function getFrequency()
  {
    return $this->frequency;
  }
}


class_alias(GooglePrivacyDlpV2DiscoveryInspectTemplateModifiedCadence::class, 'Google_Service_DLP_GooglePrivacyDlpV2DiscoveryInspectTemplateModifiedCadence');
