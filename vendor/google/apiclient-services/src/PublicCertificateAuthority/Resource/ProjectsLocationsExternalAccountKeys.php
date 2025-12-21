<?php


namespace Google\Service\PublicCertificateAuthority\Resource;

use Google\Service\PublicCertificateAuthority\ExternalAccountKey;


class ProjectsLocationsExternalAccountKeys extends \Google\Service\Resource
{
  
  public function create($parent, ExternalAccountKey $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], ExternalAccountKey::class);
  }
}


class_alias(ProjectsLocationsExternalAccountKeys::class, 'Google_Service_PublicCertificateAuthority_Resource_ProjectsLocationsExternalAccountKeys');
