<?php


namespace Google\Service\Contentwarehouse;

class CloudAiPlatformTenantresourceTenantProjectResource extends \Google\Collection
{
  protected $collection_key = 'tenantServiceAccounts';
  protected $cloudSqlInstancesType = CloudAiPlatformTenantresourceCloudSqlInstanceConfig::class;
  protected $cloudSqlInstancesDataType = 'array';
  protected $gcsBucketsType = CloudAiPlatformTenantresourceGcsBucketConfig::class;
  protected $gcsBucketsDataType = 'array';
  protected $iamPolicyBindingsType = CloudAiPlatformTenantresourceIamPolicyBinding::class;
  protected $iamPolicyBindingsDataType = 'array';
  protected $infraSpannerConfigsType = CloudAiPlatformTenantresourceInfraSpannerConfig::class;
  protected $infraSpannerConfigsDataType = 'array';
  
  public $tag;
  protected $tenantProjectConfigType = CloudAiPlatformTenantresourceTenantProjectConfig::class;
  protected $tenantProjectConfigDataType = '';
  
  public $tenantProjectId;
  
  public $tenantProjectNumber;
  protected $tenantServiceAccountsType = CloudAiPlatformTenantresourceTenantServiceAccountIdentity::class;
  protected $tenantServiceAccountsDataType = 'array';

  
  public function setCloudSqlInstances($cloudSqlInstances)
  {
    $this->cloudSqlInstances = $cloudSqlInstances;
  }
  
  public function getCloudSqlInstances()
  {
    return $this->cloudSqlInstances;
  }
  
  public function setGcsBuckets($gcsBuckets)
  {
    $this->gcsBuckets = $gcsBuckets;
  }
  
  public function getGcsBuckets()
  {
    return $this->gcsBuckets;
  }
  
  public function setIamPolicyBindings($iamPolicyBindings)
  {
    $this->iamPolicyBindings = $iamPolicyBindings;
  }
  
  public function getIamPolicyBindings()
  {
    return $this->iamPolicyBindings;
  }
  
  public function setInfraSpannerConfigs($infraSpannerConfigs)
  {
    $this->infraSpannerConfigs = $infraSpannerConfigs;
  }
  
  public function getInfraSpannerConfigs()
  {
    return $this->infraSpannerConfigs;
  }
  
  public function setTag($tag)
  {
    $this->tag = $tag;
  }
  
  public function getTag()
  {
    return $this->tag;
  }
  
  public function setTenantProjectConfig(CloudAiPlatformTenantresourceTenantProjectConfig $tenantProjectConfig)
  {
    $this->tenantProjectConfig = $tenantProjectConfig;
  }
  
  public function getTenantProjectConfig()
  {
    return $this->tenantProjectConfig;
  }
  
  public function setTenantProjectId($tenantProjectId)
  {
    $this->tenantProjectId = $tenantProjectId;
  }
  
  public function getTenantProjectId()
  {
    return $this->tenantProjectId;
  }
  
  public function setTenantProjectNumber($tenantProjectNumber)
  {
    $this->tenantProjectNumber = $tenantProjectNumber;
  }
  
  public function getTenantProjectNumber()
  {
    return $this->tenantProjectNumber;
  }
  
  public function setTenantServiceAccounts($tenantServiceAccounts)
  {
    $this->tenantServiceAccounts = $tenantServiceAccounts;
  }
  
  public function getTenantServiceAccounts()
  {
    return $this->tenantServiceAccounts;
  }
}


class_alias(CloudAiPlatformTenantresourceTenantProjectResource::class, 'Google_Service_Contentwarehouse_CloudAiPlatformTenantresourceTenantProjectResource');
