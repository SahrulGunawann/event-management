<?php


namespace Google\Service\CloudSearch;

class PaygateInfo extends \Google\Model
{
  
  public $callEndingSoonWarningTime;
  
  public $callEndingTime;
  
  public $showUpgradePromos;

  
  public function setCallEndingSoonWarningTime($callEndingSoonWarningTime)
  {
    $this->callEndingSoonWarningTime = $callEndingSoonWarningTime;
  }
  
  public function getCallEndingSoonWarningTime()
  {
    return $this->callEndingSoonWarningTime;
  }
  
  public function setCallEndingTime($callEndingTime)
  {
    $this->callEndingTime = $callEndingTime;
  }
  
  public function getCallEndingTime()
  {
    return $this->callEndingTime;
  }
  
  public function setShowUpgradePromos($showUpgradePromos)
  {
    $this->showUpgradePromos = $showUpgradePromos;
  }
  
  public function getShowUpgradePromos()
  {
    return $this->showUpgradePromos;
  }
}


class_alias(PaygateInfo::class, 'Google_Service_CloudSearch_PaygateInfo');
