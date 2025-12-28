<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1EngineCommonConfig extends \Google\Model
{
  
  public $companyName;

  
  public function setCompanyName($companyName)
  {
    $this->companyName = $companyName;
  }
  
  public function getCompanyName()
  {
    return $this->companyName;
  }
}


class_alias(GoogleCloudDiscoveryengineV1EngineCommonConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1EngineCommonConfig');
