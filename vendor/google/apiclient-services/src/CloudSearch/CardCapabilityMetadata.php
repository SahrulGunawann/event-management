<?php


namespace Google\Service\CloudSearch;

class CardCapabilityMetadata extends \Google\Collection
{
  protected $collection_key = 'requiredCapabilities';
  
  public $requiredCapabilities;

  
  public function setRequiredCapabilities($requiredCapabilities)
  {
    $this->requiredCapabilities = $requiredCapabilities;
  }
  
  public function getRequiredCapabilities()
  {
    return $this->requiredCapabilities;
  }
}


class_alias(CardCapabilityMetadata::class, 'Google_Service_CloudSearch_CardCapabilityMetadata');
