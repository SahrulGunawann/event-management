<?php


namespace Google\Service\Appengine\Resource;

use Google\Service\Appengine\AppengineEmpty;
use Google\Service\Appengine\BatchUpdateIngressRulesRequest;
use Google\Service\Appengine\BatchUpdateIngressRulesResponse;
use Google\Service\Appengine\FirewallRule;
use Google\Service\Appengine\ListIngressRulesResponse;


class AppsFirewallIngressRules extends \Google\Service\Resource
{
  
  public function batchUpdate($appsId, BatchUpdateIngressRulesRequest $postBody, $optParams = [])
  {
    $params = ['appsId' => $appsId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchUpdate', [$params], BatchUpdateIngressRulesResponse::class);
  }
  
  public function create($appsId, FirewallRule $postBody, $optParams = [])
  {
    $params = ['appsId' => $appsId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], FirewallRule::class);
  }
  
  public function delete($appsId, $ingressRulesId, $optParams = [])
  {
    $params = ['appsId' => $appsId, 'ingressRulesId' => $ingressRulesId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], AppengineEmpty::class);
  }
  
  public function get($appsId, $ingressRulesId, $optParams = [])
  {
    $params = ['appsId' => $appsId, 'ingressRulesId' => $ingressRulesId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], FirewallRule::class);
  }
  
  public function listAppsFirewallIngressRules($appsId, $optParams = [])
  {
    $params = ['appsId' => $appsId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListIngressRulesResponse::class);
  }
  
  public function patch($appsId, $ingressRulesId, FirewallRule $postBody, $optParams = [])
  {
    $params = ['appsId' => $appsId, 'ingressRulesId' => $ingressRulesId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], FirewallRule::class);
  }
}


class_alias(AppsFirewallIngressRules::class, 'Google_Service_Appengine_Resource_AppsFirewallIngressRules');
