<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DeployRequestDeployConfig extends \Google\Model
{
  protected $dedicatedResourcesType = GoogleCloudAiplatformV1DedicatedResources::class;
  protected $dedicatedResourcesDataType = '';
  
  public $fastTryoutEnabled;
  
  public $systemLabels;

  
  public function setDedicatedResources(GoogleCloudAiplatformV1DedicatedResources $dedicatedResources)
  {
    $this->dedicatedResources = $dedicatedResources;
  }
  
  public function getDedicatedResources()
  {
    return $this->dedicatedResources;
  }
  
  public function setFastTryoutEnabled($fastTryoutEnabled)
  {
    $this->fastTryoutEnabled = $fastTryoutEnabled;
  }
  
  public function getFastTryoutEnabled()
  {
    return $this->fastTryoutEnabled;
  }
  
  public function setSystemLabels($systemLabels)
  {
    $this->systemLabels = $systemLabels;
  }
  
  public function getSystemLabels()
  {
    return $this->systemLabels;
  }
}


class_alias(GoogleCloudAiplatformV1DeployRequestDeployConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DeployRequestDeployConfig');
