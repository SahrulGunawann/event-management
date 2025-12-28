<?php


namespace Google\Service\Contactcenterinsights\Resource;

use Google\Service\Contactcenterinsights\GoogleCloudContactcenterinsightsV1InitializeEncryptionSpecRequest;
use Google\Service\Contactcenterinsights\GoogleLongrunningOperation;


class ProjectsLocationsEncryptionSpec extends \Google\Service\Resource
{
  
  public function initialize($name, GoogleCloudContactcenterinsightsV1InitializeEncryptionSpecRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('initialize', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(ProjectsLocationsEncryptionSpec::class, 'Google_Service_Contactcenterinsights_Resource_ProjectsLocationsEncryptionSpec');
