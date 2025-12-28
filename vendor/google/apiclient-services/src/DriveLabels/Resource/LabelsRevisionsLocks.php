<?php


namespace Google\Service\DriveLabels\Resource;

use Google\Service\DriveLabels\GoogleAppsDriveLabelsV2ListLabelLocksResponse;


class LabelsRevisionsLocks extends \Google\Service\Resource
{
  
  public function listLabelsRevisionsLocks($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleAppsDriveLabelsV2ListLabelLocksResponse::class);
  }
}


class_alias(LabelsRevisionsLocks::class, 'Google_Service_DriveLabels_Resource_LabelsRevisionsLocks');
