<?php


namespace Google\Service\MyBusinessBusinessInformation\Resource;

use Google\Service\MyBusinessBusinessInformation\Attributes as AttributesModel;


class LocationsAttributes extends \Google\Service\Resource
{
  
  public function getGoogleUpdated($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getGoogleUpdated', [$params], AttributesModel::class);
  }
}


class_alias(LocationsAttributes::class, 'Google_Service_MyBusinessBusinessInformation_Resource_LocationsAttributes');
