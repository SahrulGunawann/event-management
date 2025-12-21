<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaCustomerConfig extends \Google\Model
{
  protected $cloudKmsConfigType = GoogleCloudIntegrationsV1alphaCloudKmsConfig::class;
  protected $cloudKmsConfigDataType = '';
  
  public $enableHttpCall;
  
  public $enableManagedAiFeatures;
  
  public $enableVariableMasking;
  
  public $runAsServiceAccount;

  
  public function setCloudKmsConfig(GoogleCloudIntegrationsV1alphaCloudKmsConfig $cloudKmsConfig)
  {
    $this->cloudKmsConfig = $cloudKmsConfig;
  }
  
  public function getCloudKmsConfig()
  {
    return $this->cloudKmsConfig;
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
  
  public function setEnableVariableMasking($enableVariableMasking)
  {
    $this->enableVariableMasking = $enableVariableMasking;
  }
  
  public function getEnableVariableMasking()
  {
    return $this->enableVariableMasking;
  }
  
  public function setRunAsServiceAccount($runAsServiceAccount)
  {
    $this->runAsServiceAccount = $runAsServiceAccount;
  }
  
  public function getRunAsServiceAccount()
  {
    return $this->runAsServiceAccount;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaCustomerConfig::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaCustomerConfig');
