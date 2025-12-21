<?php


namespace Google\Service\SecurityCommandCenter;

class AzureMetadata extends \Google\Collection
{
  protected $collection_key = 'managementGroups';
  protected $managementGroupsType = AzureManagementGroup::class;
  protected $managementGroupsDataType = 'array';
  protected $resourceGroupType = AzureResourceGroup::class;
  protected $resourceGroupDataType = '';
  protected $subscriptionType = AzureSubscription::class;
  protected $subscriptionDataType = '';
  protected $tenantType = AzureTenant::class;
  protected $tenantDataType = '';

  
  public function setManagementGroups($managementGroups)
  {
    $this->managementGroups = $managementGroups;
  }
  
  public function getManagementGroups()
  {
    return $this->managementGroups;
  }
  
  public function setResourceGroup(AzureResourceGroup $resourceGroup)
  {
    $this->resourceGroup = $resourceGroup;
  }
  
  public function getResourceGroup()
  {
    return $this->resourceGroup;
  }
  
  public function setSubscription(AzureSubscription $subscription)
  {
    $this->subscription = $subscription;
  }
  
  public function getSubscription()
  {
    return $this->subscription;
  }
  
  public function setTenant(AzureTenant $tenant)
  {
    $this->tenant = $tenant;
  }
  
  public function getTenant()
  {
    return $this->tenant;
  }
}


class_alias(AzureMetadata::class, 'Google_Service_SecurityCommandCenter_AzureMetadata');
