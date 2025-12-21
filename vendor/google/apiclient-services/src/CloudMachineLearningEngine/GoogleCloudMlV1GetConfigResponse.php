<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1GetConfigResponse extends \Google\Model
{
  protected $configType = GoogleCloudMlV1Config::class;
  protected $configDataType = '';
  
  public $serviceAccount;
  
  public $serviceAccountProject;

  
  public function setConfig(GoogleCloudMlV1Config $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setServiceAccountProject($serviceAccountProject)
  {
    $this->serviceAccountProject = $serviceAccountProject;
  }
  
  public function getServiceAccountProject()
  {
    return $this->serviceAccountProject;
  }
}


class_alias(GoogleCloudMlV1GetConfigResponse::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1GetConfigResponse');
