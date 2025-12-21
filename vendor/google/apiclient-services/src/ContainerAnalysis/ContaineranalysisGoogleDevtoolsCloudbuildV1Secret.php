<?php


namespace Google\Service\ContainerAnalysis;

class ContaineranalysisGoogleDevtoolsCloudbuildV1Secret extends \Google\Model
{
  
  public $kmsKeyName;
  
  public $secretEnv;

  
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
  }
  
  public function setSecretEnv($secretEnv)
  {
    $this->secretEnv = $secretEnv;
  }
  
  public function getSecretEnv()
  {
    return $this->secretEnv;
  }
}


class_alias(ContaineranalysisGoogleDevtoolsCloudbuildV1Secret::class, 'Google_Service_ContainerAnalysis_ContaineranalysisGoogleDevtoolsCloudbuildV1Secret');
