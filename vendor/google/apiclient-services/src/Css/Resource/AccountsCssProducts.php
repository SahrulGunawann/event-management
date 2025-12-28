<?php


namespace Google\Service\Css\Resource;

use Google\Service\Css\CssProduct;
use Google\Service\Css\ListCssProductsResponse;


class AccountsCssProducts extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], CssProduct::class);
  }
  
  public function listAccountsCssProducts($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListCssProductsResponse::class);
  }
}


class_alias(AccountsCssProducts::class, 'Google_Service_Css_Resource_AccountsCssProducts');
