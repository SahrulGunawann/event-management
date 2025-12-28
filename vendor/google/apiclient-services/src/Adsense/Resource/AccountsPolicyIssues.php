<?php


namespace Google\Service\Adsense\Resource;

use Google\Service\Adsense\ListPolicyIssuesResponse;
use Google\Service\Adsense\PolicyIssue;


class AccountsPolicyIssues extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], PolicyIssue::class);
  }
  
  public function listAccountsPolicyIssues($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListPolicyIssuesResponse::class);
  }
}


class_alias(AccountsPolicyIssues::class, 'Google_Service_Adsense_Resource_AccountsPolicyIssues');
