<?php


namespace Google\Service\TagManager\Resource;

use Google\Service\TagManager\ContainerVersionHeader;
use Google\Service\TagManager\ListContainerVersionsResponse;


class AccountsContainersVersionHeaders extends \Google\Service\Resource
{
  
  public function latest($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('latest', [$params], ContainerVersionHeader::class);
  }
  
  public function listAccountsContainersVersionHeaders($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListContainerVersionsResponse::class);
  }
}


class_alias(AccountsContainersVersionHeaders::class, 'Google_Service_TagManager_Resource_AccountsContainersVersionHeaders');
