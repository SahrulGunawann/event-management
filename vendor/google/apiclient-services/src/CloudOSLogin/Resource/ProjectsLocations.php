<?php


namespace Google\Service\CloudOSLogin\Resource;

use Google\Service\CloudOSLogin\SignSshPublicKeyRequest;
use Google\Service\CloudOSLogin\SignSshPublicKeyResponse;


class ProjectsLocations extends \Google\Service\Resource
{
  
  public function signSshPublicKey($parent, SignSshPublicKeyRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('signSshPublicKey', [$params], SignSshPublicKeyResponse::class);
  }
}


class_alias(ProjectsLocations::class, 'Google_Service_CloudOSLogin_Resource_ProjectsLocations');
