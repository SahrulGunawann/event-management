<?php


namespace Google\Service\AndroidManagement\Resource;

use Google\Service\AndroidManagement\AndroidmanagementEmpty;
use Google\Service\AndroidManagement\Enterprise;
use Google\Service\AndroidManagement\GenerateEnterpriseUpgradeUrlRequest;
use Google\Service\AndroidManagement\GenerateEnterpriseUpgradeUrlResponse;
use Google\Service\AndroidManagement\ListEnterprisesResponse;


class Enterprises extends \Google\Service\Resource
{
  
  public function create(Enterprise $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Enterprise::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], AndroidmanagementEmpty::class);
  }
  
  public function generateEnterpriseUpgradeUrl($name, GenerateEnterpriseUpgradeUrlRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('generateEnterpriseUpgradeUrl', [$params], GenerateEnterpriseUpgradeUrlResponse::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Enterprise::class);
  }
  
  public function listEnterprises($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListEnterprisesResponse::class);
  }
  
  public function patch($name, Enterprise $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Enterprise::class);
  }
}


class_alias(Enterprises::class, 'Google_Service_AndroidManagement_Resource_Enterprises');
