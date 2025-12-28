<?php


namespace Google\Service\Connectors;

class SloEligibility extends \Google\Model
{
  
  public $eligible;
  
  public $reason;

  
  public function setEligible($eligible)
  {
    $this->eligible = $eligible;
  }
  
  public function getEligible()
  {
    return $this->eligible;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
}


class_alias(SloEligibility::class, 'Google_Service_Connectors_SloEligibility');
