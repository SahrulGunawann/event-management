<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineLoggingSourceLocation extends \Google\Model
{
  
  public $functionName;

  
  public function setFunctionName($functionName)
  {
    $this->functionName = $functionName;
  }
  
  public function getFunctionName()
  {
    return $this->functionName;
  }
}


class_alias(GoogleCloudDiscoveryengineLoggingSourceLocation::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineLoggingSourceLocation');
