<?php


namespace Google\Service\AndroidEnterprise\Resource;

use Google\Service\AndroidEnterprise\WebApp;
use Google\Service\AndroidEnterprise\WebAppsListResponse;


class Webapps extends \Google\Service\Resource
{
  
  public function delete($enterpriseId, $webAppId, $optParams = [])
  {
    $params = ['enterpriseId' => $enterpriseId, 'webAppId' => $webAppId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($enterpriseId, $webAppId, $optParams = [])
  {
    $params = ['enterpriseId' => $enterpriseId, 'webAppId' => $webAppId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], WebApp::class);
  }
  
  public function insert($enterpriseId, WebApp $postBody, $optParams = [])
  {
    $params = ['enterpriseId' => $enterpriseId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], WebApp::class);
  }
  
  public function listWebapps($enterpriseId, $optParams = [])
  {
    $params = ['enterpriseId' => $enterpriseId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], WebAppsListResponse::class);
  }
  
  public function update($enterpriseId, $webAppId, WebApp $postBody, $optParams = [])
  {
    $params = ['enterpriseId' => $enterpriseId, 'webAppId' => $webAppId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], WebApp::class);
  }
}


class_alias(Webapps::class, 'Google_Service_AndroidEnterprise_Resource_Webapps');
