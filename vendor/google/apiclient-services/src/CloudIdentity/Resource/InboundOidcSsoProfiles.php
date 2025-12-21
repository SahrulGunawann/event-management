<?php


namespace Google\Service\CloudIdentity\Resource;

use Google\Service\CloudIdentity\InboundOidcSsoProfile;
use Google\Service\CloudIdentity\ListInboundOidcSsoProfilesResponse;
use Google\Service\CloudIdentity\Operation;


class InboundOidcSsoProfiles extends \Google\Service\Resource
{
  
  public function create(InboundOidcSsoProfile $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Operation::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], InboundOidcSsoProfile::class);
  }
  
  public function listInboundOidcSsoProfiles($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListInboundOidcSsoProfilesResponse::class);
  }
  
  public function patch($name, InboundOidcSsoProfile $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(InboundOidcSsoProfiles::class, 'Google_Service_CloudIdentity_Resource_InboundOidcSsoProfiles');
