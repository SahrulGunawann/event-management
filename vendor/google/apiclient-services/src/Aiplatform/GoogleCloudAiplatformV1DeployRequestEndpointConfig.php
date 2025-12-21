<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DeployRequestEndpointConfig extends \Google\Model
{
  
  public $dedicatedEndpointDisabled;
  
  public $dedicatedEndpointEnabled;
  
  public $endpointDisplayName;
  
  public $endpointUserId;
  
  public $labels;
  protected $privateServiceConnectConfigType = GoogleCloudAiplatformV1PrivateServiceConnectConfig::class;
  protected $privateServiceConnectConfigDataType = '';

  
  public function setDedicatedEndpointDisabled($dedicatedEndpointDisabled)
  {
    $this->dedicatedEndpointDisabled = $dedicatedEndpointDisabled;
  }
  
  public function getDedicatedEndpointDisabled()
  {
    return $this->dedicatedEndpointDisabled;
  }
  
  public function setDedicatedEndpointEnabled($dedicatedEndpointEnabled)
  {
    $this->dedicatedEndpointEnabled = $dedicatedEndpointEnabled;
  }
  
  public function getDedicatedEndpointEnabled()
  {
    return $this->dedicatedEndpointEnabled;
  }
  
  public function setEndpointDisplayName($endpointDisplayName)
  {
    $this->endpointDisplayName = $endpointDisplayName;
  }
  
  public function getEndpointDisplayName()
  {
    return $this->endpointDisplayName;
  }
  
  public function setEndpointUserId($endpointUserId)
  {
    $this->endpointUserId = $endpointUserId;
  }
  
  public function getEndpointUserId()
  {
    return $this->endpointUserId;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setPrivateServiceConnectConfig(GoogleCloudAiplatformV1PrivateServiceConnectConfig $privateServiceConnectConfig)
  {
    $this->privateServiceConnectConfig = $privateServiceConnectConfig;
  }
  
  public function getPrivateServiceConnectConfig()
  {
    return $this->privateServiceConnectConfig;
  }
}


class_alias(GoogleCloudAiplatformV1DeployRequestEndpointConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DeployRequestEndpointConfig');
