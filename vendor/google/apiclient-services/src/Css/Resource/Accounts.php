<?php


namespace Google\Service\Css\Resource;

use Google\Service\Css\Account;
use Google\Service\Css\ListChildAccountsResponse;
use Google\Service\Css\UpdateAccountLabelsRequest;


class Accounts extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Account::class);
  }
  
  public function listChildAccounts($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('listChildAccounts', [$params], ListChildAccountsResponse::class);
  }
  
  public function updateLabels($name, UpdateAccountLabelsRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateLabels', [$params], Account::class);
  }
}


class_alias(Accounts::class, 'Google_Service_Css_Resource_Accounts');
