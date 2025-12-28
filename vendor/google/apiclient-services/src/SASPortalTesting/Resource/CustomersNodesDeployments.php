<?php


namespace Google\Service\SASPortalTesting\Resource;

use Google\Service\SASPortalTesting\SasPortalDeployment;
use Google\Service\SASPortalTesting\SasPortalListDeploymentsResponse;


class CustomersNodesDeployments extends \Google\Service\Resource
{
  
  public function create($parent, SasPortalDeployment $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], SasPortalDeployment::class);
  }
  
  public function listCustomersNodesDeployments($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], SasPortalListDeploymentsResponse::class);
  }
}


class_alias(CustomersNodesDeployments::class, 'Google_Service_SASPortalTesting_Resource_CustomersNodesDeployments');
