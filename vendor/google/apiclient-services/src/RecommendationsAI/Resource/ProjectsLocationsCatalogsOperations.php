<?php


namespace Google\Service\RecommendationsAI\Resource;

use Google\Service\RecommendationsAI\GoogleLongrunningListOperationsResponse;
use Google\Service\RecommendationsAI\GoogleLongrunningOperation;


class ProjectsLocationsCatalogsOperations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleLongrunningOperation::class);
  }
  
  public function listProjectsLocationsCatalogsOperations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleLongrunningListOperationsResponse::class);
  }
}


class_alias(ProjectsLocationsCatalogsOperations::class, 'Google_Service_RecommendationsAI_Resource_ProjectsLocationsCatalogsOperations');
