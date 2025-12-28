<?php


namespace Google\Service\TagManager\Resource;

use Google\Service\TagManager\Destination;
use Google\Service\TagManager\ListDestinationsResponse;


class AccountsContainersDestinations extends \Google\Service\Resource
{
  
  public function get($path, $optParams = [])
  {
    $params = ['path' => $path];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Destination::class);
  }
  
  public function link($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('link', [$params], Destination::class);
  }
  
  public function listAccountsContainersDestinations($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDestinationsResponse::class);
  }
}


class_alias(AccountsContainersDestinations::class, 'Google_Service_TagManager_Resource_AccountsContainersDestinations');
