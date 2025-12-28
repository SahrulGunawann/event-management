<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1Config extends \Google\Model
{
  
  public $tpuServiceAccount;

  
  public function setTpuServiceAccount($tpuServiceAccount)
  {
    $this->tpuServiceAccount = $tpuServiceAccount;
  }
  
  public function getTpuServiceAccount()
  {
    return $this->tpuServiceAccount;
  }
}


class_alias(GoogleCloudMlV1Config::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1Config');
