<?php


namespace Google\Service\Appengine\Resource;

use Google\Service\Appengine\ExportAppImageRequest;
use Google\Service\Appengine\Operation;
use Google\Service\Appengine\Version;


class ProjectsLocationsApplicationsServicesVersions extends \Google\Service\Resource
{
  
  public function delete($projectsId, $locationsId, $applicationsId, $servicesId, $versionsId, $optParams = [])
  {
    $params = ['projectsId' => $projectsId, 'locationsId' => $locationsId, 'applicationsId' => $applicationsId, 'servicesId' => $servicesId, 'versionsId' => $versionsId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function exportAppImage($projectsId, $locationsId, $applicationsId, $servicesId, $versionsId, ExportAppImageRequest $postBody, $optParams = [])
  {
    $params = ['projectsId' => $projectsId, 'locationsId' => $locationsId, 'applicationsId' => $applicationsId, 'servicesId' => $servicesId, 'versionsId' => $versionsId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('exportAppImage', [$params], Operation::class);
  }
  
  public function patch($projectsId, $locationsId, $applicationsId, $servicesId, $versionsId, Version $postBody, $optParams = [])
  {
    $params = ['projectsId' => $projectsId, 'locationsId' => $locationsId, 'applicationsId' => $applicationsId, 'servicesId' => $servicesId, 'versionsId' => $versionsId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsApplicationsServicesVersions::class, 'Google_Service_Appengine_Resource_ProjectsLocationsApplicationsServicesVersions');
