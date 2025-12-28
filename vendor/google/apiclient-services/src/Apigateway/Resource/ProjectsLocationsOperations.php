<?php


namespace Google\Service\Apigateway\Resource;

use Google\Service\Apigateway\ApigatewayCancelOperationRequest;
use Google\Service\Apigateway\ApigatewayEmpty;
use Google\Service\Apigateway\ApigatewayListOperationsResponse;
use Google\Service\Apigateway\ApigatewayOperation;


class ProjectsLocationsOperations extends \Google\Service\Resource
{
  
  public function cancel($name, ApigatewayCancelOperationRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], ApigatewayEmpty::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], ApigatewayEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ApigatewayOperation::class);
  }
  
  public function listProjectsLocationsOperations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ApigatewayListOperationsResponse::class);
  }
}


class_alias(ProjectsLocationsOperations::class, 'Google_Service_Apigateway_Resource_ProjectsLocationsOperations');
