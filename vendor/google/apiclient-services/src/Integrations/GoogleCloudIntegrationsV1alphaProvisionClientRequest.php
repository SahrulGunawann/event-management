<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaProvisionClientRequest extends \Google\Model
{
  protected $cloudKmsConfigType = GoogleCloudIntegrationsV1alphaCloudKmsConfig::class;
  protected $cloudKmsConfigDataType = '';
  
  public $createSampleWorkflows;
  
  public $enableHttpCall;
  
  public $enableManagedAiFeatures;
  
  public $provisionGmek;
  
  public $runAsServiceAccount;
  
  public $skipCpProvision;

  
  public function setCloudKmsConfig(GoogleCloudIntegrationsV1alphaCloudKmsConfig $cloudKmsConfig)
  {
    $this->cloudKmsConfig = $cloudKmsConfig;
  }
  
  public function getCloudKmsConfig()
  {
    return $this->cloudKmsConfig;
  }
  
  public function setCreateSampleWorkflows($createSampleWorkflows)
  {
    $this->createSampleWorkflows = $createSampleWorkflows;
  }
  
  public function getCreateSampleWorkflows()
  {
    return $this->createSampleWorkflows;
  }
  
  public function setEnableHttpCall($enableHttpCall)
  {
    $this->enableHttpCall = $enableHttpCall;
  }
  
  public function getEnableHttpCall()
  {
    return $this->enableHttpCall;
  }
  
  public function setEnableManagedAiFeatures($enableManagedAiFeatures)
  {
    $this->enableManagedAiFeatures = $enableManagedAiFeatures;
  }
  
  public function getEnableManagedAiFeatures()
  {
    return $this->enableManagedAiFeatures;
  }
  
  public function setProvisionGmek($provisionGmek)
  {
    $this->provisionGmek = $provisionGmek;
  }
  
  public function getProvisionGmek()
  {
    return $this->provisionGmek;
  }
  
  public function setRunAsServiceAccount($runAsServiceAccount)
  {
    $this->runAsServiceAccount = $runAsServiceAccount;
  }
  
  public function getRunAsServiceAccount()
  {
    return $this->runAsServiceAccount;
  }
  
  public function setSkipCpProvision($skipCpProvision)
  {
    $this->skipCpProvision = $skipCpProvision;
  }
  
  public function getSkipCpProvision()
  {
    return $this->skipCpProvision;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaProvisionClientRequest::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaProvisionClientRequest');
