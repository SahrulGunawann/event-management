<?php


namespace Google\Service\PaymentsResellerSubscription;

class CycleOptions extends \Google\Model
{
  protected $initialCycleDurationType = Duration::class;
  protected $initialCycleDurationDataType = '';

  
  public function setInitialCycleDuration(Duration $initialCycleDuration)
  {
    $this->initialCycleDuration = $initialCycleDuration;
  }
  
  public function getInitialCycleDuration()
  {
    return $this->initialCycleDuration;
  }
}


class_alias(CycleOptions::class, 'Google_Service_PaymentsResellerSubscription_CycleOptions');
