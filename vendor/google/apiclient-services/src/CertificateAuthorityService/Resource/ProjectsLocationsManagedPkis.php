<?php


namespace Google\Service\CertificateAuthorityService\Resource;

use Google\Service\CertificateAuthorityService\Policy;


class ProjectsLocationsManagedPkis extends \Google\Service\Resource
{
  
  public function getIamPolicy($resource, $optParams = [])
  {
    $params = ['resource' => $resource];
    $params = array_merge($params, $optParams);
    return $this->call('getIamPolicy', [$params], Policy::class);
  }
}


class_alias(ProjectsLocationsManagedPkis::class, 'Google_Service_CertificateAuthorityService_Resource_ProjectsLocationsManagedPkis');
