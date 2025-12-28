<?php


namespace Google\Service\CloudRetail\Resource;

use Google\Service\CloudRetail\GoogleLongrunningOperation;


class ProjectsLocationsCatalogsBranchesOperations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(ProjectsLocationsCatalogsBranchesOperations::class, 'Google_Service_CloudRetail_Resource_ProjectsLocationsCatalogsBranchesOperations');
