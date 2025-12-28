<?php


namespace Google\Service\CloudWorkstations;

class GceConfidentialInstanceConfig extends \Google\Model
{
  
  public $enableConfidentialCompute;

  
  public function setEnableConfidentialCompute($enableConfidentialCompute)
  {
    $this->enableConfidentialCompute = $enableConfidentialCompute;
  }
  
  public function getEnableConfidentialCompute()
  {
    return $this->enableConfidentialCompute;
  }
}


class_alias(GceConfidentialInstanceConfig::class, 'Google_Service_CloudWorkstations_GceConfidentialInstanceConfig');
