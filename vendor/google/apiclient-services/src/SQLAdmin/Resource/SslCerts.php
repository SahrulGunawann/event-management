<?php


namespace Google\Service\SQLAdmin\Resource;

use Google\Service\SQLAdmin\Operation;
use Google\Service\SQLAdmin\SslCert;
use Google\Service\SQLAdmin\SslCertsCreateEphemeralRequest;
use Google\Service\SQLAdmin\SslCertsInsertRequest;
use Google\Service\SQLAdmin\SslCertsInsertResponse;
use Google\Service\SQLAdmin\SslCertsListResponse;


class SslCerts extends \Google\Service\Resource
{
  
  public function createEphemeral($project, $instance, SslCertsCreateEphemeralRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'instance' => $instance, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('createEphemeral', [$params], SslCert::class);
  }
  
  public function delete($project, $instance, $sha1Fingerprint, $optParams = [])
  {
    $params = ['project' => $project, 'instance' => $instance, 'sha1Fingerprint' => $sha1Fingerprint];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $instance, $sha1Fingerprint, $optParams = [])
  {
    $params = ['project' => $project, 'instance' => $instance, 'sha1Fingerprint' => $sha1Fingerprint];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], SslCert::class);
  }
  
  public function insert($project, $instance, SslCertsInsertRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'instance' => $instance, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], SslCertsInsertResponse::class);
  }
  
  public function listSslCerts($project, $instance, $optParams = [])
  {
    $params = ['project' => $project, 'instance' => $instance];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], SslCertsListResponse::class);
  }
}


class_alias(SslCerts::class, 'Google_Service_SQLAdmin_Resource_SslCerts');
