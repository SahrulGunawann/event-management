<?php


namespace Google\Service\AndroidPublisher\Resource;

use Google\Service\AndroidPublisher\InternalAppSharingArtifact;


class Internalappsharingartifacts extends \Google\Service\Resource
{
  
  public function uploadapk($packageName, $optParams = [])
  {
    $params = ['packageName' => $packageName];
    $params = array_merge($params, $optParams);
    return $this->call('uploadapk', [$params], InternalAppSharingArtifact::class);
  }
  
  public function uploadbundle($packageName, $optParams = [])
  {
    $params = ['packageName' => $packageName];
    $params = array_merge($params, $optParams);
    return $this->call('uploadbundle', [$params], InternalAppSharingArtifact::class);
  }
}


class_alias(Internalappsharingartifacts::class, 'Google_Service_AndroidPublisher_Resource_Internalappsharingartifacts');
