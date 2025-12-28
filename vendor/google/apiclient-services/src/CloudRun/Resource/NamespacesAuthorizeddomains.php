<?php


namespace Google\Service\CloudRun\Resource;

use Google\Service\CloudRun\ListAuthorizedDomainsResponse;


class NamespacesAuthorizeddomains extends \Google\Service\Resource
{
  
  public function listNamespacesAuthorizeddomains($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAuthorizedDomainsResponse::class);
  }
}


class_alias(NamespacesAuthorizeddomains::class, 'Google_Service_CloudRun_Resource_NamespacesAuthorizeddomains');
