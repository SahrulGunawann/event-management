<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2AzureMetadata extends \Google\Collection
{
  protected $collection_key = 'managementGroups';
  protected $managementGroupsType = GoogleCloudSecuritycenterV2AzureManagementGroup::class;
  protected $managementGroupsDataType = 'array';
  protected $resourceGroupType = GoogleCloudSecuritycenterV2AzureResourceGroup::class;
  protected $resourceGroupDataType = '';
  protected $subscriptionType = GoogleCloudSecuritycenterV2AzureSubscription::class;
  protected $subscriptionDataType = '';
  protected $tenantType = GoogleCloudSecuritycenterV2AzureTenant::class;
  protected $tenantDataType = '';

  
  public function setManagementGroups($managementGroups)
  {
    $this->managementGroups = $managementGroups;
  }
  
  public function getManagementGroups()
  {
    return $this->managementGroups;
  }
  
  public function setResourceGroup(GoogleCloudSecuritycenterV2AzureResourceGroup $resourceGroup)
  {
    $this->resourceGroup = $resourceGroup;
  }
  
  public function getResourceGroup()
  {
    return $this->resourceGroup;
  }
  
  public function setSubscription(GoogleCloudSecuritycenterV2AzureSubscription $subscription)
  {
    $this->subscription = $subscription;
  }
  
  public function getSubscription()
  {
    return $this->subscription;
  }
  
  public function setTenant(GoogleCloudSecuritycenterV2AzureTenant $tenant)
  {
    $this->tenant = $tenant;
  }
  
  public function getTenant()
  {
    return $this->tenant;
  }
}


class_alias(GoogleCloudSecuritycenterV2AzureMetadata::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2AzureMetadata');
