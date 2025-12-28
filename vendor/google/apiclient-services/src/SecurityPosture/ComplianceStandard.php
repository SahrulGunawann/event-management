<?php


namespace Google\Service\SecurityPosture;

class ComplianceStandard extends \Google\Model
{
  
  public $control;
  
  public $standard;

  
  public function setControl($control)
  {
    $this->control = $control;
  }
  
  public function getControl()
  {
    return $this->control;
  }
  
  public function setStandard($standard)
  {
    $this->standard = $standard;
  }
  
  public function getStandard()
  {
    return $this->standard;
  }
}


class_alias(ComplianceStandard::class, 'Google_Service_SecurityPosture_ComplianceStandard');
