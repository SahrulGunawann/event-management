<?php


namespace Google\Service\BlockchainNodeEngine;

class ValidatorConfig extends \Google\Collection
{
  protected $collection_key = 'mevRelayUrls';
  
  public $beaconFeeRecipient;
  
  public $managedValidatorClient;
  
  public $mevRelayUrls;

  
  public function setBeaconFeeRecipient($beaconFeeRecipient)
  {
    $this->beaconFeeRecipient = $beaconFeeRecipient;
  }
  
  public function getBeaconFeeRecipient()
  {
    return $this->beaconFeeRecipient;
  }
  
  public function setManagedValidatorClient($managedValidatorClient)
  {
    $this->managedValidatorClient = $managedValidatorClient;
  }
  
  public function getManagedValidatorClient()
  {
    return $this->managedValidatorClient;
  }
  
  public function setMevRelayUrls($mevRelayUrls)
  {
    $this->mevRelayUrls = $mevRelayUrls;
  }
  
  public function getMevRelayUrls()
  {
    return $this->mevRelayUrls;
  }
}


class_alias(ValidatorConfig::class, 'Google_Service_BlockchainNodeEngine_ValidatorConfig');
