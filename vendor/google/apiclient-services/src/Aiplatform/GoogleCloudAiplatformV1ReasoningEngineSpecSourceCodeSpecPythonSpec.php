<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ReasoningEngineSpecSourceCodeSpecPythonSpec extends \Google\Model
{
  
  public $entrypointModule;
  
  public $entrypointObject;
  
  public $requirementsFile;
  
  public $version;

  
  public function setEntrypointModule($entrypointModule)
  {
    $this->entrypointModule = $entrypointModule;
  }
  
  public function getEntrypointModule()
  {
    return $this->entrypointModule;
  }
  
  public function setEntrypointObject($entrypointObject)
  {
    $this->entrypointObject = $entrypointObject;
  }
  
  public function getEntrypointObject()
  {
    return $this->entrypointObject;
  }
  
  public function setRequirementsFile($requirementsFile)
  {
    $this->requirementsFile = $requirementsFile;
  }
  
  public function getRequirementsFile()
  {
    return $this->requirementsFile;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(GoogleCloudAiplatformV1ReasoningEngineSpecSourceCodeSpecPythonSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ReasoningEngineSpecSourceCodeSpecPythonSpec');
