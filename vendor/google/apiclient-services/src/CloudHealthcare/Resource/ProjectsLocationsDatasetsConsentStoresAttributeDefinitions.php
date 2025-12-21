<?php


namespace Google\Service\CloudHealthcare\Resource;

use Google\Service\CloudHealthcare\AttributeDefinition;
use Google\Service\CloudHealthcare\HealthcareEmpty;
use Google\Service\CloudHealthcare\ListAttributeDefinitionsResponse;


class ProjectsLocationsDatasetsConsentStoresAttributeDefinitions extends \Google\Service\Resource
{
  
  public function create($parent, AttributeDefinition $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], AttributeDefinition::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], HealthcareEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], AttributeDefinition::class);
  }
  
  public function listProjectsLocationsDatasetsConsentStoresAttributeDefinitions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAttributeDefinitionsResponse::class);
  }
  
  public function patch($name, AttributeDefinition $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], AttributeDefinition::class);
  }
}


class_alias(ProjectsLocationsDatasetsConsentStoresAttributeDefinitions::class, 'Google_Service_CloudHealthcare_Resource_ProjectsLocationsDatasetsConsentStoresAttributeDefinitions');
