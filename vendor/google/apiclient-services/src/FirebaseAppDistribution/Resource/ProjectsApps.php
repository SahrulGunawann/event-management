<?php


namespace Google\Service\FirebaseAppDistribution\Resource;

use Google\Service\FirebaseAppDistribution\GoogleFirebaseAppdistroV1AabInfo;


class ProjectsApps extends \Google\Service\Resource
{
  
  public function getAabInfo($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getAabInfo', [$params], GoogleFirebaseAppdistroV1AabInfo::class);
  }
}


class_alias(ProjectsApps::class, 'Google_Service_FirebaseAppDistribution_Resource_ProjectsApps');
