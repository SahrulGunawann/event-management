<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1NotebookSoftwareConfig extends \Google\Collection
{
  protected $collection_key = 'env';
  protected $colabImageType = GoogleCloudAiplatformV1ColabImage::class;
  protected $colabImageDataType = '';
  protected $envType = GoogleCloudAiplatformV1EnvVar::class;
  protected $envDataType = 'array';
  protected $postStartupScriptConfigType = GoogleCloudAiplatformV1PostStartupScriptConfig::class;
  protected $postStartupScriptConfigDataType = '';

  
  public function setColabImage(GoogleCloudAiplatformV1ColabImage $colabImage)
  {
    $this->colabImage = $colabImage;
  }
  
  public function getColabImage()
  {
    return $this->colabImage;
  }
  
  public function setEnv($env)
  {
    $this->env = $env;
  }
  
  public function getEnv()
  {
    return $this->env;
  }
  
  public function setPostStartupScriptConfig(GoogleCloudAiplatformV1PostStartupScriptConfig $postStartupScriptConfig)
  {
    $this->postStartupScriptConfig = $postStartupScriptConfig;
  }
  
  public function getPostStartupScriptConfig()
  {
    return $this->postStartupScriptConfig;
  }
}


class_alias(GoogleCloudAiplatformV1NotebookSoftwareConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1NotebookSoftwareConfig');
