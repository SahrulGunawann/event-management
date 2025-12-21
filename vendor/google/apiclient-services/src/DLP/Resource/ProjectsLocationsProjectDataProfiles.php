<?php


namespace Google\Service\DLP\Resource;

use Google\Service\DLP\GooglePrivacyDlpV2ListProjectDataProfilesResponse;
use Google\Service\DLP\GooglePrivacyDlpV2ProjectDataProfile;


class ProjectsLocationsProjectDataProfiles extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GooglePrivacyDlpV2ProjectDataProfile::class);
  }
  
  public function listProjectsLocationsProjectDataProfiles($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GooglePrivacyDlpV2ListProjectDataProfilesResponse::class);
  }
}


class_alias(ProjectsLocationsProjectDataProfiles::class, 'Google_Service_DLP_Resource_ProjectsLocationsProjectDataProfiles');
