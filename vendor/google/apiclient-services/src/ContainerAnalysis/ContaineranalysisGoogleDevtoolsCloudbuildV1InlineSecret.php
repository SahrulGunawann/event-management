<?php


namespace Google\Service\ContainerAnalysis;

class ContaineranalysisGoogleDevtoolsCloudbuildV1InlineSecret extends \Google\Model
{
  
  public $envMap;
  
  public $kmsKeyName;

  
  public function setEnvMap($envMap)
  {
    $this->envMap = $envMap;
  }
  
  public function getEnvMap()
  {
    return $this->envMap;
  }
  
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
  }
}


class_alias(ContaineranalysisGoogleDevtoolsCloudbuildV1InlineSecret::class, 'Google_Service_ContainerAnalysis_ContaineranalysisGoogleDevtoolsCloudbuildV1InlineSecret');
