<?php


namespace Google\Service\Apigee\Resource;

use Google\Service\Apigee\GoogleCloudApigeeV1ListSecurityFeedbackResponse;
use Google\Service\Apigee\GoogleCloudApigeeV1SecurityFeedback;
use Google\Service\Apigee\GoogleProtobufEmpty;


class OrganizationsSecurityFeedback extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudApigeeV1SecurityFeedback $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudApigeeV1SecurityFeedback::class);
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
    return $this->call('get', [$params], GoogleCloudApigeeV1SecurityFeedback::class);
  }
  
  public function listOrganizationsSecurityFeedback($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudApigeeV1ListSecurityFeedbackResponse::class);
  }
  
  public function patch($name, GoogleCloudApigeeV1SecurityFeedback $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudApigeeV1SecurityFeedback::class);
  }
}


class_alias(OrganizationsSecurityFeedback::class, 'Google_Service_Apigee_Resource_OrganizationsSecurityFeedback');
