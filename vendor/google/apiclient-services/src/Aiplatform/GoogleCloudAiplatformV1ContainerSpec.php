<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ContainerSpec extends \Google\Collection
{
  protected $collection_key = 'env';
  
  public $args;
  
  public $command;
  protected $envType = GoogleCloudAiplatformV1EnvVar::class;
  protected $envDataType = 'array';
  
  public $imageUri;

  
  public function setArgs($args)
  {
    $this->args = $args;
  }
  
  public function getArgs()
  {
    return $this->args;
  }
  
  public function setCommand($command)
  {
    $this->command = $command;
  }
  
  public function getCommand()
  {
    return $this->command;
  }
  
  public function setEnv($env)
  {
    $this->env = $env;
  }
  
  public function getEnv()
  {
    return $this->env;
  }
  
  public function setImageUri($imageUri)
  {
    $this->imageUri = $imageUri;
  }
  
  public function getImageUri()
  {
    return $this->imageUri;
  }
}


class_alias(GoogleCloudAiplatformV1ContainerSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ContainerSpec');
