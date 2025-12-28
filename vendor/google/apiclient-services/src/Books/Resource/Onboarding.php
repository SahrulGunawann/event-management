<?php


namespace Google\Service\Books\Resource;

use Google\Service\Books\Category;
use Google\Service\Books\Volume2;


class Onboarding extends \Google\Service\Resource
{
  
  public function listCategories($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('listCategories', [$params], Category::class);
  }
  
  public function listCategoryVolumes($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('listCategoryVolumes', [$params], Volume2::class);
  }
}


class_alias(Onboarding::class, 'Google_Service_Books_Resource_Onboarding');
