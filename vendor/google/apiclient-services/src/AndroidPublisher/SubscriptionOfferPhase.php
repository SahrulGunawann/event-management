<?php


namespace Google\Service\AndroidPublisher;

class SubscriptionOfferPhase extends \Google\Collection
{
  protected $collection_key = 'regionalConfigs';
  
  public $duration;
  protected $otherRegionsConfigType = OtherRegionsSubscriptionOfferPhaseConfig::class;
  protected $otherRegionsConfigDataType = '';
  
  public $recurrenceCount;
  protected $regionalConfigsType = RegionalSubscriptionOfferPhaseConfig::class;
  protected $regionalConfigsDataType = 'array';

  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  
  public function setOtherRegionsConfig(OtherRegionsSubscriptionOfferPhaseConfig $otherRegionsConfig)
  {
    $this->otherRegionsConfig = $otherRegionsConfig;
  }
  
  public function getOtherRegionsConfig()
  {
    return $this->otherRegionsConfig;
  }
  
  public function setRecurrenceCount($recurrenceCount)
  {
    $this->recurrenceCount = $recurrenceCount;
  }
  
  public function getRecurrenceCount()
  {
    return $this->recurrenceCount;
  }
  
  public function setRegionalConfigs($regionalConfigs)
  {
    $this->regionalConfigs = $regionalConfigs;
  }
  
  public function getRegionalConfigs()
  {
    return $this->regionalConfigs;
  }
}


class_alias(SubscriptionOfferPhase::class, 'Google_Service_AndroidPublisher_SubscriptionOfferPhase');
