<?php


namespace Google\Service\Document\Resource;

use Google\Service\Document\GoogleProtobufEmpty;


class Operations extends \Google\Service\Resource
{
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleProtobufEmpty::class);
  }
}


class_alias(Operations::class, 'Google_Service_Document_Resource_Operations');
