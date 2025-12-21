<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ToolComputerUse extends \Google\Collection
{
  
  public const ENVIRONMENT_ENVIRONMENT_UNSPECIFIED = 'ENVIRONMENT_UNSPECIFIED';
  
  public const ENVIRONMENT_ENVIRONMENT_BROWSER = 'ENVIRONMENT_BROWSER';
  protected $collection_key = 'excludedPredefinedFunctions';
  
  public $environment;
  
  public $excludedPredefinedFunctions;

  
  public function setEnvironment($environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
  
  public function setExcludedPredefinedFunctions($excludedPredefinedFunctions)
  {
    $this->excludedPredefinedFunctions = $excludedPredefinedFunctions;
  }
  
  public function getExcludedPredefinedFunctions()
  {
    return $this->excludedPredefinedFunctions;
  }
}


class_alias(GoogleCloudAiplatformV1ToolComputerUse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ToolComputerUse');
