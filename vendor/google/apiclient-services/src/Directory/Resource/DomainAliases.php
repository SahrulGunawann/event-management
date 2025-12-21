<?php


namespace Google\Service\Directory\Resource;

use Google\Service\Directory\DomainAlias;
use Google\Service\Directory\DomainAliases as DomainAliasesModel;


class DomainAliases extends \Google\Service\Resource
{
  
  public function delete($customer, $domainAliasName, $optParams = [])
  {
    $params = ['customer' => $customer, 'domainAliasName' => $domainAliasName];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($customer, $domainAliasName, $optParams = [])
  {
    $params = ['customer' => $customer, 'domainAliasName' => $domainAliasName];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], DomainAlias::class);
  }
  
  public function insert($customer, DomainAlias $postBody, $optParams = [])
  {
    $params = ['customer' => $customer, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], DomainAlias::class);
  }
  
  public function listDomainAliases($customer, $optParams = [])
  {
    $params = ['customer' => $customer];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], DomainAliasesModel::class);
  }
}


class_alias(DomainAliases::class, 'Google_Service_Directory_Resource_DomainAliases');
