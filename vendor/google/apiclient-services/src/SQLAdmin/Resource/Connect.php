<?php


namespace Google\Service\SQLAdmin\Resource;

use Google\Service\SQLAdmin\ConnectSettings;
use Google\Service\SQLAdmin\GenerateEphemeralCertRequest;
use Google\Service\SQLAdmin\GenerateEphemeralCertResponse;


class Connect extends \Google\Service\Resource
{
  
  public function generateEphemeralCert($project, $instance, GenerateEphemeralCertRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'instance' => $instance, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('generateEphemeralCert', [$params], GenerateEphemeralCertResponse::class);
  }
  
  public function get($project, $instance, $optParams = [])
  {
    $params = ['project' => $project, 'instance' => $instance];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ConnectSettings::class);
  }
}


class_alias(Connect::class, 'Google_Service_SQLAdmin_Resource_Connect');
