<?php


namespace Google\Service\Css\Resource;

use Google\Service\Css\AccountLabel;
use Google\Service\Css\CssEmpty;
use Google\Service\Css\ListAccountLabelsResponse;


class AccountsLabels extends \Google\Service\Resource
{
  
  public function create($parent, AccountLabel $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], AccountLabel::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], CssEmpty::class);
  }
  
  public function listAccountsLabels($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAccountLabelsResponse::class);
  }
  
  public function patch($name, AccountLabel $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], AccountLabel::class);
  }
}


class_alias(AccountsLabels::class, 'Google_Service_Css_Resource_AccountsLabels');
