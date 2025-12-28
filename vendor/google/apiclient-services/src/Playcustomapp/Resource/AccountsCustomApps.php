<?php


namespace Google\Service\Playcustomapp\Resource;

use Google\Service\Playcustomapp\CustomApp;


class AccountsCustomApps extends \Google\Service\Resource
{
  
  public function create($account, CustomApp $postBody, $optParams = [])
  {
    $params = ['account' => $account, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], CustomApp::class);
  }
}


class_alias(AccountsCustomApps::class, 'Google_Service_Playcustomapp_Resource_AccountsCustomApps');
