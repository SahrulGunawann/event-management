<?php


namespace Google\Service\APIhub\Resource;

use Google\Service\APIhub\GoogleCloudApihubV1HostProjectRegistration;
use Google\Service\APIhub\GoogleCloudApihubV1ListHostProjectRegistrationsResponse;


class ProjectsLocationsHostProjectRegistrations extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudApihubV1HostProjectRegistration $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudApihubV1HostProjectRegistration::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudApihubV1HostProjectRegistration::class);
  }
  
  public function listProjectsLocationsHostProjectRegistrations($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudApihubV1ListHostProjectRegistrationsResponse::class);
  }
}


class_alias(ProjectsLocationsHostProjectRegistrations::class, 'Google_Service_APIhub_Resource_ProjectsLocationsHostProjectRegistrations');
