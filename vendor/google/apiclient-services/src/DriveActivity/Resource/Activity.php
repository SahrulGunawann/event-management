<?php


namespace Google\Service\DriveActivity\Resource;

use Google\Service\DriveActivity\QueryDriveActivityRequest;
use Google\Service\DriveActivity\QueryDriveActivityResponse;


class Activity extends \Google\Service\Resource
{
  
  public function query(QueryDriveActivityRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('query', [$params], QueryDriveActivityResponse::class);
  }
}


class_alias(Activity::class, 'Google_Service_DriveActivity_Resource_Activity');
