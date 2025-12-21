<?php


namespace Google\Service\SecurityPosture;

class IaC extends \Google\Model
{
  
  public $tfPlan;

  
  public function setTfPlan($tfPlan)
  {
    $this->tfPlan = $tfPlan;
  }
  
  public function getTfPlan()
  {
    return $this->tfPlan;
  }
}


class_alias(IaC::class, 'Google_Service_SecurityPosture_IaC');
