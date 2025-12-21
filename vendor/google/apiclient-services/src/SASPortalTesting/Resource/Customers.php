<?php


namespace Google\Service\SASPortalTesting\Resource;

use Google\Service\SASPortalTesting\SasPortalCustomer;
use Google\Service\SASPortalTesting\SasPortalListCustomersResponse;
use Google\Service\SASPortalTesting\SasPortalListGcpProjectDeploymentsResponse;
use Google\Service\SASPortalTesting\SasPortalListLegacyOrganizationsResponse;
use Google\Service\SASPortalTesting\SasPortalMigrateOrganizationRequest;
use Google\Service\SASPortalTesting\SasPortalOperation;
use Google\Service\SASPortalTesting\SasPortalProvisionDeploymentRequest;
use Google\Service\SASPortalTesting\SasPortalProvisionDeploymentResponse;
use Google\Service\SASPortalTesting\SasPortalSetupSasAnalyticsRequest;


class Customers extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], SasPortalCustomer::class);
  }
  
  public function listCustomers($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], SasPortalListCustomersResponse::class);
  }
  
  public function listGcpProjectDeployments($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('listGcpProjectDeployments', [$params], SasPortalListGcpProjectDeploymentsResponse::class);
  }
  
  public function listLegacyOrganizations($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('listLegacyOrganizations', [$params], SasPortalListLegacyOrganizationsResponse::class);
  }
  
  public function migrateOrganization(SasPortalMigrateOrganizationRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('migrateOrganization', [$params], SasPortalOperation::class);
  }
  
  public function patch($name, SasPortalCustomer $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], SasPortalCustomer::class);
  }
  
  public function provisionDeployment(SasPortalProvisionDeploymentRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('provisionDeployment', [$params], SasPortalProvisionDeploymentResponse::class);
  }
  
  public function setupSasAnalytics(SasPortalSetupSasAnalyticsRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setupSasAnalytics', [$params], SasPortalOperation::class);
  }
}


class_alias(Customers::class, 'Google_Service_SASPortalTesting_Resource_Customers');
