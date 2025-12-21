<?php


namespace Google\Service\Appengine\Resource;

use Google\Service\Appengine\AppengineEmpty;
use Google\Service\Appengine\AuthorizedCertificate;
use Google\Service\Appengine\ListAuthorizedCertificatesResponse;


class ProjectsLocationsApplicationsAuthorizedCertificates extends \Google\Service\Resource
{
  
  public function create($projectsId, $locationsId, $applicationsId, AuthorizedCertificate $postBody, $optParams = [])
  {
    $params = ['projectsId' => $projectsId, 'locationsId' => $locationsId, 'applicationsId' => $applicationsId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], AuthorizedCertificate::class);
  }
  
  public function delete($projectsId, $locationsId, $applicationsId, $authorizedCertificatesId, $optParams = [])
  {
    $params = ['projectsId' => $projectsId, 'locationsId' => $locationsId, 'applicationsId' => $applicationsId, 'authorizedCertificatesId' => $authorizedCertificatesId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], AppengineEmpty::class);
  }
  
  public function get($projectsId, $locationsId, $applicationsId, $authorizedCertificatesId, $optParams = [])
  {
    $params = ['projectsId' => $projectsId, 'locationsId' => $locationsId, 'applicationsId' => $applicationsId, 'authorizedCertificatesId' => $authorizedCertificatesId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], AuthorizedCertificate::class);
  }
  
  public function listProjectsLocationsApplicationsAuthorizedCertificates($projectsId, $locationsId, $applicationsId, $optParams = [])
  {
    $params = ['projectsId' => $projectsId, 'locationsId' => $locationsId, 'applicationsId' => $applicationsId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAuthorizedCertificatesResponse::class);
  }
  
  public function patch($projectsId, $locationsId, $applicationsId, $authorizedCertificatesId, AuthorizedCertificate $postBody, $optParams = [])
  {
    $params = ['projectsId' => $projectsId, 'locationsId' => $locationsId, 'applicationsId' => $applicationsId, 'authorizedCertificatesId' => $authorizedCertificatesId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], AuthorizedCertificate::class);
  }
}


class_alias(ProjectsLocationsApplicationsAuthorizedCertificates::class, 'Google_Service_Appengine_Resource_ProjectsLocationsApplicationsAuthorizedCertificates');
