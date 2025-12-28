<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DiscoverySchemaModifiedCadence extends \Google\Collection
{
  
  public const FREQUENCY_UPDATE_FREQUENCY_UNSPECIFIED = 'UPDATE_FREQUENCY_UNSPECIFIED';
  
  public const FREQUENCY_UPDATE_FREQUENCY_NEVER = 'UPDATE_FREQUENCY_NEVER';
  
  public const FREQUENCY_UPDATE_FREQUENCY_DAILY = 'UPDATE_FREQUENCY_DAILY';
  
  public const FREQUENCY_UPDATE_FREQUENCY_MONTHLY = 'UPDATE_FREQUENCY_MONTHLY';
  protected $collection_key = 'types';
  
  public $frequency;
  
  public $types;

  
  public function setFrequency($frequency)
  {
    $this->frequency = $frequency;
  }
  
  public function getFrequency()
  {
    return $this->frequency;
  }
  
  public function setTypes($types)
  {
    $this->types = $types;
  }
  
  public function getTypes()
  {
    return $this->types;
  }
}


class_alias(GooglePrivacyDlpV2DiscoverySchemaModifiedCadence::class, 'Google_Service_DLP_GooglePrivacyDlpV2DiscoverySchemaModifiedCadence');
