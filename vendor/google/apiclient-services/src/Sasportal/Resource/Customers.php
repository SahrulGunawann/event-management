<?php


namespace Google\Service\Sasportal\Resource;

use Google\Service\Sasportal\SasPortalCustomer;
use Google\Service\Sasportal\SasPortalListCustomersResponse;
use Google\Service\Sasportal\SasPortalListGcpProjectDeploymentsResponse;
use Google\Service\Sasportal\SasPortalListLegacyOrganizationsResponse;
use Google\Service\Sasportal\SasPortalMigrateOrganizationRequest;
use Google\Service\Sasportal\SasPortalOperation;
use Google\Service\Sasportal\SasPortalProvisionDeploymentRequest;
use Google\Service\Sasportal\SasPortalProvisionDeploymentResponse;
use Google\Service\Sasportal\SasPortalSetupSasAnalyticsRequest;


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


class_alias(Customers::class, 'Google_Service_Sasportal_Resource_Customers');
