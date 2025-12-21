<?php


namespace Google\Service\Container;

class ComplianceStandard extends \Google\Model
{
  
  public $standard;

  
  public function setStandard($standard)
  {
    $this->standard = $standard;
  }
  
  public function getStandard()
  {
    return $this->standard;
  }
}


class_alias(ComplianceStandard::class, 'Google_Service_Container_ComplianceStandard');
