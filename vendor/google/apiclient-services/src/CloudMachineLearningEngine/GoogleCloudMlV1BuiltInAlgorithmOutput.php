<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1BuiltInAlgorithmOutput extends \Google\Model
{
  
  public $framework;
  
  public $modelPath;
  
  public $pythonVersion;
  
  public $runtimeVersion;

  
  public function setFramework($framework)
  {
    $this->framework = $framework;
  }
  
  public function getFramework()
  {
    return $this->framework;
  }
  
  public function setModelPath($modelPath)
  {
    $this->modelPath = $modelPath;
  }
  
  public function getModelPath()
  {
    return $this->modelPath;
  }
  
  public function setPythonVersion($pythonVersion)
  {
    $this->pythonVersion = $pythonVersion;
  }
  
  public function getPythonVersion()
  {
    return $this->pythonVersion;
  }
  
  public function setRuntimeVersion($runtimeVersion)
  {
    $this->runtimeVersion = $runtimeVersion;
  }
  
  public function getRuntimeVersion()
  {
    return $this->runtimeVersion;
  }
}


class_alias(GoogleCloudMlV1BuiltInAlgorithmOutput::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1BuiltInAlgorithmOutput');
