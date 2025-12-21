<?php


namespace Google\Service\Adsense\Resource;

use Google\Service\Adsense\ListSitesResponse;
use Google\Service\Adsense\Site;


class AccountsSites extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Site::class);
  }
  
  public function listAccountsSites($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListSitesResponse::class);
  }
}


class_alias(AccountsSites::class, 'Google_Service_Adsense_Resource_AccountsSites');
