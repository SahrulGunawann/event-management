<?php


namespace Google\Service\Apigee\Resource;

use Google\Service\Apigee\GoogleCloudApigeeV1ListSecurityMonitoringConditionsResponse;
use Google\Service\Apigee\GoogleCloudApigeeV1SecurityMonitoringCondition;
use Google\Service\Apigee\GoogleProtobufEmpty;


class OrganizationsSecurityMonitoringConditions extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudApigeeV1SecurityMonitoringCondition $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudApigeeV1SecurityMonitoringCondition::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleProtobufEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudApigeeV1SecurityMonitoringCondition::class);
  }
  
  public function listOrganizationsSecurityMonitoringConditions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudApigeeV1ListSecurityMonitoringConditionsResponse::class);
  }
  
  public function patch($name, GoogleCloudApigeeV1SecurityMonitoringCondition $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudApigeeV1SecurityMonitoringCondition::class);
  }
}


class_alias(OrganizationsSecurityMonitoringConditions::class, 'Google_Service_Apigee_Resource_OrganizationsSecurityMonitoringConditions');
