<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ReasoningEngineSpecPackageSpec extends \Google\Model
{
  
  public $dependencyFilesGcsUri;
  
  public $pickleObjectGcsUri;
  
  public $pythonVersion;
  
  public $requirementsGcsUri;

  
  public function setDependencyFilesGcsUri($dependencyFilesGcsUri)
  {
    $this->dependencyFilesGcsUri = $dependencyFilesGcsUri;
  }
  
  public function getDependencyFilesGcsUri()
  {
    return $this->dependencyFilesGcsUri;
  }
  
  public function setPickleObjectGcsUri($pickleObjectGcsUri)
  {
    $this->pickleObjectGcsUri = $pickleObjectGcsUri;
  }
  
  public function getPickleObjectGcsUri()
  {
    return $this->pickleObjectGcsUri;
  }
  
  public function setPythonVersion($pythonVersion)
  {
    $this->pythonVersion = $pythonVersion;
  }
  
  public function getPythonVersion()
  {
    return $this->pythonVersion;
  }
  
  public function setRequirementsGcsUri($requirementsGcsUri)
  {
    $this->requirementsGcsUri = $requirementsGcsUri;
  }
  
  public function getRequirementsGcsUri()
  {
    return $this->requirementsGcsUri;
  }
}


class_alias(GoogleCloudAiplatformV1ReasoningEngineSpecPackageSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ReasoningEngineSpecPackageSpec');
