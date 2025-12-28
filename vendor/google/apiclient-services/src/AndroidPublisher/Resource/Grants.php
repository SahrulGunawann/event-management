<?php


namespace Google\Service\AndroidPublisher\Resource;

use Google\Service\AndroidPublisher\Grant;


class Grants extends \Google\Service\Resource
{
  
  public function create($parent, Grant $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Grant::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function patch($name, Grant $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Grant::class);
  }
}


class_alias(Grants::class, 'Google_Service_AndroidPublisher_Resource_Grants');
