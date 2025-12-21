<?php


namespace Google\Service\Firebasestorage\Resource;

use Google\Service\Firebasestorage\DefaultBucket;
use Google\Service\Firebasestorage\FirebasestorageEmpty;


class Projects extends \Google\Service\Resource
{
  
  public function deleteDefaultBucket($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('deleteDefaultBucket', [$params], FirebasestorageEmpty::class);
  }
  
  public function getDefaultBucket($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getDefaultBucket', [$params], DefaultBucket::class);
  }
}


class_alias(Projects::class, 'Google_Service_Firebasestorage_Resource_Projects');
