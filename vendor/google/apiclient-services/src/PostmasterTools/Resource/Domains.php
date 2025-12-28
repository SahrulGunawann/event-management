<?php


namespace Google\Service\PostmasterTools\Resource;

use Google\Service\PostmasterTools\Domain;
use Google\Service\PostmasterTools\ListDomainsResponse;


class Domains extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Domain::class);
  }
  
  public function listDomains($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDomainsResponse::class);
  }
}


class_alias(Domains::class, 'Google_Service_PostmasterTools_Resource_Domains');
