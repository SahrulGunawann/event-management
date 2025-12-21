<?php


namespace Google\Service\DriveLabels\Resource;

use Google\Service\DriveLabels\GoogleAppsDriveLabelsV2UserCapabilities;


class Users extends \Google\Service\Resource
{
  
  public function getCapabilities($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getCapabilities', [$params], GoogleAppsDriveLabelsV2UserCapabilities::class);
  }
}


class_alias(Users::class, 'Google_Service_DriveLabels_Resource_Users');
