<?php


namespace Google\Service\Dataproc;

class ConfidentialInstanceConfig extends \Google\Model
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


class_alias(ConfidentialInstanceConfig::class, 'Google_Service_Dataproc_ConfidentialInstanceConfig');
