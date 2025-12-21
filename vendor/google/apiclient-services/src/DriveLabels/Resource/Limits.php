<?php


namespace Google\Service\DriveLabels\Resource;

use Google\Service\DriveLabels\GoogleAppsDriveLabelsV2LabelLimits;


class Limits extends \Google\Service\Resource
{
  
  public function getLabel($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('getLabel', [$params], GoogleAppsDriveLabelsV2LabelLimits::class);
  }
}


class_alias(Limits::class, 'Google_Service_DriveLabels_Resource_Limits');
