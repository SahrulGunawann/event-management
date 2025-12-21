<?php


namespace Google\Service\ManufacturerCenter\Resource;

use Google\Service\ManufacturerCenter\Attributes;
use Google\Service\ManufacturerCenter\ListProductsResponse;
use Google\Service\ManufacturerCenter\ManufacturersEmpty;
use Google\Service\ManufacturerCenter\Product;


class AccountsProducts extends \Google\Service\Resource
{
  
  public function delete($parent, $name, $optParams = [])
  {
    $params = ['parent' => $parent, 'name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], ManufacturersEmpty::class);
  }
  
  public function get($parent, $name, $optParams = [])
  {
    $params = ['parent' => $parent, 'name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Product::class);
  }
  
  public function listAccountsProducts($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListProductsResponse::class);
  }
  
  public function update($parent, $name, Attributes $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], ManufacturersEmpty::class);
  }
}


class_alias(AccountsProducts::class, 'Google_Service_ManufacturerCenter_Resource_AccountsProducts');
