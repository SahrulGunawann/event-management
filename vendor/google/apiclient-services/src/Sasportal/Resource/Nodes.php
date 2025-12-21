<?php


namespace Google\Service\Sasportal\Resource;

use Google\Service\Sasportal\SasPortalNode;


class Nodes extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], SasPortalNode::class);
  }
}


class_alias(Nodes::class, 'Google_Service_Sasportal_Resource_Nodes');
