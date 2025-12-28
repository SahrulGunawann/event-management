<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PythonPackageSpec extends \Google\Collection
{
  protected $collection_key = 'packageUris';
  
  public $args;
  protected $envType = GoogleCloudAiplatformV1EnvVar::class;
  protected $envDataType = 'array';
  
  public $executorImageUri;
  
  public $packageUris;
  
  public $pythonModule;

  
  public function setArgs($args)
  {
    $this->args = $args;
  }
  
  public function getArgs()
  {
    return $this->args;
  }
  
  public function setEnv($env)
  {
    $this->env = $env;
  }
  
  public function getEnv()
  {
    return $this->env;
  }
  
  public function setExecutorImageUri($executorImageUri)
  {
    $this->executorImageUri = $executorImageUri;
  }
  
  public function getExecutorImageUri()
  {
    return $this->executorImageUri;
  }
  
  public function setPackageUris($packageUris)
  {
    $this->packageUris = $packageUris;
  }
  
  public function getPackageUris()
  {
    return $this->packageUris;
  }
  
  public function setPythonModule($pythonModule)
  {
    $this->pythonModule = $pythonModule;
  }
  
  public function getPythonModule()
  {
    return $this->pythonModule;
  }
}


class_alias(GoogleCloudAiplatformV1PythonPackageSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PythonPackageSpec');
