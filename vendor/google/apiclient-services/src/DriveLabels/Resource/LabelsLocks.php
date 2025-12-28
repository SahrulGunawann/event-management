<?php


namespace Google\Service\DriveLabels\Resource;

use Google\Service\DriveLabels\GoogleAppsDriveLabelsV2ListLabelLocksResponse;


class LabelsLocks extends \Google\Service\Resource
{
  
  public function listLabelsLocks($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleAppsDriveLabelsV2ListLabelLocksResponse::class);
  }
}


class_alias(LabelsLocks::class, 'Google_Service_DriveLabels_Resource_LabelsLocks');
