<?php


namespace Google\Service\Books\Resource;

use Google\Service\Books\Metadata;


class Dictionary extends \Google\Service\Resource
{
  
  public function listOfflineMetadata($cpksver, $optParams = [])
  {
    $params = ['cpksver' => $cpksver];
    $params = array_merge($params, $optParams);
    return $this->call('listOfflineMetadata', [$params], Metadata::class);
  }
}


class_alias(Dictionary::class, 'Google_Service_Books_Resource_Dictionary');
