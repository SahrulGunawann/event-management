<?php


namespace Google\Service\MyBusinessBusinessInformation\Resource;

use Google\Service\MyBusinessBusinessInformation\BatchGetCategoriesResponse;
use Google\Service\MyBusinessBusinessInformation\ListCategoriesResponse;


class Categories extends \Google\Service\Resource
{
  
  public function batchGet($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('batchGet', [$params], BatchGetCategoriesResponse::class);
  }
  
  public function listCategories($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListCategoriesResponse::class);
  }
}


class_alias(Categories::class, 'Google_Service_MyBusinessBusinessInformation_Resource_Categories');
