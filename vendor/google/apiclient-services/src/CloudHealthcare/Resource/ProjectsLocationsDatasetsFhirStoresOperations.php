<?php


namespace Google\Service\CloudHealthcare\Resource;

use Google\Service\CloudHealthcare\HttpBody;


class ProjectsLocationsDatasetsFhirStoresOperations extends \Google\Service\Resource
{
  
  public function deleteFhirOperation($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete-fhir-operation', [$params], HttpBody::class);
  }
  
  public function getFhirOperationStatus($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get-fhir-operation-status', [$params], HttpBody::class);
  }
}


class_alias(ProjectsLocationsDatasetsFhirStoresOperations::class, 'Google_Service_CloudHealthcare_Resource_ProjectsLocationsDatasetsFhirStoresOperations');
