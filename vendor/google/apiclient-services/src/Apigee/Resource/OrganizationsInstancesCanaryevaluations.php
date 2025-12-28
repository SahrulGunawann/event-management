<?php


namespace Google\Service\Apigee\Resource;

use Google\Service\Apigee\GoogleCloudApigeeV1CanaryEvaluation;
use Google\Service\Apigee\GoogleLongrunningOperation;


class OrganizationsInstancesCanaryevaluations extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudApigeeV1CanaryEvaluation $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleLongrunningOperation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudApigeeV1CanaryEvaluation::class);
  }
}


class_alias(OrganizationsInstancesCanaryevaluations::class, 'Google_Service_Apigee_Resource_OrganizationsInstancesCanaryevaluations');
