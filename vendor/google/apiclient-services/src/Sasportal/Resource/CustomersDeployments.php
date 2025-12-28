<?php


namespace Google\Service\Sasportal\Resource;

use Google\Service\Sasportal\SasPortalDeployment;
use Google\Service\Sasportal\SasPortalEmpty;
use Google\Service\Sasportal\SasPortalListDeploymentsResponse;
use Google\Service\Sasportal\SasPortalMoveDeploymentRequest;
use Google\Service\Sasportal\SasPortalOperation;


class CustomersDeployments extends \Google\Service\Resource
{
  
  public function create($parent, SasPortalDeployment $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], SasPortalDeployment::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], SasPortalEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], SasPortalDeployment::class);
  }
  
  public function listCustomersDeployments($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], SasPortalListDeploymentsResponse::class);
  }
  
  public function move($name, SasPortalMoveDeploymentRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('move', [$params], SasPortalOperation::class);
  }
  
  public function patch($name, SasPortalDeployment $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], SasPortalDeployment::class);
  }
}


class_alias(CustomersDeployments::class, 'Google_Service_Sasportal_Resource_CustomersDeployments');
