<?php


namespace Google\Service\Directory\Resource;

use Google\Service\Directory\Domains as DomainsModel;
use Google\Service\Directory\Domains2;


class Domains extends \Google\Service\Resource
{
  
  public function delete($customer, $domainName, $optParams = [])
  {
    $params = ['customer' => $customer, 'domainName' => $domainName];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($customer, $domainName, $optParams = [])
  {
    $params = ['customer' => $customer, 'domainName' => $domainName];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], DomainsModel::class);
  }
  
  public function insert($customer, DomainsModel $postBody, $optParams = [])
  {
    $params = ['customer' => $customer, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], DomainsModel::class);
  }
  
  public function listDomains($customer, $optParams = [])
  {
    $params = ['customer' => $customer];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], Domains2::class);
  }
}


class_alias(Domains::class, 'Google_Service_Directory_Resource_Domains');
