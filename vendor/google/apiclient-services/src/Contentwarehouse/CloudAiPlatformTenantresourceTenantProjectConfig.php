<?php


namespace Google\Service\Contentwarehouse;

class CloudAiPlatformTenantresourceTenantProjectConfig extends \Google\Collection
{
  protected $collection_key = 'services';
  protected $billingConfigType = GoogleApiServiceconsumermanagementV1BillingConfig::class;
  protected $billingConfigDataType = '';
  
  public $folder;
  protected $policyBindingsType = GoogleApiServiceconsumermanagementV1PolicyBinding::class;
  protected $policyBindingsDataType = 'array';
  
  public $services;

  
  public function setBillingConfig(GoogleApiServiceconsumermanagementV1BillingConfig $billingConfig)
  {
    $this->billingConfig = $billingConfig;
  }
  
  public function getBillingConfig()
  {
    return $this->billingConfig;
  }
  
  public function setFolder($folder)
  {
    $this->folder = $folder;
  }
  
  public function getFolder()
  {
    return $this->folder;
  }
  
  public function setPolicyBindings($policyBindings)
  {
    $this->policyBindings = $policyBindings;
  }
  
  public function getPolicyBindings()
  {
    return $this->policyBindings;
  }
  
  public function setServices($services)
  {
    $this->services = $services;
  }
  
  public function getServices()
  {
    return $this->services;
  }
}


class_alias(CloudAiPlatformTenantresourceTenantProjectConfig::class, 'Google_Service_Contentwarehouse_CloudAiPlatformTenantresourceTenantProjectConfig');
