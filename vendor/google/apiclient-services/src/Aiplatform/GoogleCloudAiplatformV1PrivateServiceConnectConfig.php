<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PrivateServiceConnectConfig extends \Google\Collection
{
  protected $collection_key = 'pscAutomationConfigs';
  
  public $enablePrivateServiceConnect;
  
  public $projectAllowlist;
  protected $pscAutomationConfigsType = GoogleCloudAiplatformV1PSCAutomationConfig::class;
  protected $pscAutomationConfigsDataType = 'array';
  
  public $serviceAttachment;

  
  public function setEnablePrivateServiceConnect($enablePrivateServiceConnect)
  {
    $this->enablePrivateServiceConnect = $enablePrivateServiceConnect;
  }
  
  public function getEnablePrivateServiceConnect()
  {
    return $this->enablePrivateServiceConnect;
  }
  
  public function setProjectAllowlist($projectAllowlist)
  {
    $this->projectAllowlist = $projectAllowlist;
  }
  
  public function getProjectAllowlist()
  {
    return $this->projectAllowlist;
  }
  
  public function setPscAutomationConfigs($pscAutomationConfigs)
  {
    $this->pscAutomationConfigs = $pscAutomationConfigs;
  }
  
  public function getPscAutomationConfigs()
  {
    return $this->pscAutomationConfigs;
  }
  
  public function setServiceAttachment($serviceAttachment)
  {
    $this->serviceAttachment = $serviceAttachment;
  }
  
  public function getServiceAttachment()
  {
    return $this->serviceAttachment;
  }
}


class_alias(GoogleCloudAiplatformV1PrivateServiceConnectConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PrivateServiceConnectConfig');
