<?php


namespace Google\Service\MyBusinessBusinessInformation\Resource;

use Google\Service\MyBusinessBusinessInformation\ListAttributeMetadataResponse;


class Attributes extends \Google\Service\Resource
{
  
  public function listAttributes($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAttributeMetadataResponse::class);
  }
}


class_alias(Attributes::class, 'Google_Service_MyBusinessBusinessInformation_Resource_Attributes');
