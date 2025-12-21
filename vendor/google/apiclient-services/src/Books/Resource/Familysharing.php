<?php


namespace Google\Service\Books\Resource;

use Google\Service\Books\BooksEmpty;
use Google\Service\Books\FamilyInfo;


class Familysharing extends \Google\Service\Resource
{
  
  public function getFamilyInfo($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('getFamilyInfo', [$params], FamilyInfo::class);
  }
  
  public function share($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('share', [$params], BooksEmpty::class);
  }
  
  public function unshare($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('unshare', [$params], BooksEmpty::class);
  }
}


class_alias(Familysharing::class, 'Google_Service_Books_Resource_Familysharing');
