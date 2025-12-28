<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1Project extends \Google\Model
{
  protected $configurableBillingStatusType = GoogleCloudDiscoveryengineV1ProjectConfigurableBillingStatus::class;
  protected $configurableBillingStatusDataType = '';
  
  public $createTime;
  protected $customerProvidedConfigType = GoogleCloudDiscoveryengineV1ProjectCustomerProvidedConfig::class;
  protected $customerProvidedConfigDataType = '';
  
  public $name;
  
  public $provisionCompletionTime;
  protected $serviceTermsMapType = GoogleCloudDiscoveryengineV1ProjectServiceTerms::class;
  protected $serviceTermsMapDataType = 'map';

  
  public function setConfigurableBillingStatus(GoogleCloudDiscoveryengineV1ProjectConfigurableBillingStatus $configurableBillingStatus)
  {
    $this->configurableBillingStatus = $configurableBillingStatus;
  }
  
  public function getConfigurableBillingStatus()
  {
    return $this->configurableBillingStatus;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCustomerProvidedConfig(GoogleCloudDiscoveryengineV1ProjectCustomerProvidedConfig $customerProvidedConfig)
  {
    $this->customerProvidedConfig = $customerProvidedConfig;
  }
  
  public function getCustomerProvidedConfig()
  {
    return $this->customerProvidedConfig;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProvisionCompletionTime($provisionCompletionTime)
  {
    $this->provisionCompletionTime = $provisionCompletionTime;
  }
  
  public function getProvisionCompletionTime()
  {
    return $this->provisionCompletionTime;
  }
  
  public function setServiceTermsMap($serviceTermsMap)
  {
    $this->serviceTermsMap = $serviceTermsMap;
  }
  
  public function getServiceTermsMap()
  {
    return $this->serviceTermsMap;
  }
}


class_alias(GoogleCloudDiscoveryengineV1Project::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1Project');
