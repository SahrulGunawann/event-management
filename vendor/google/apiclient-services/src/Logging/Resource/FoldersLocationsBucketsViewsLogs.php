<?php


namespace Google\Service\Logging\Resource;

use Google\Service\Logging\ListLogsResponse;


class FoldersLocationsBucketsViewsLogs extends \Google\Service\Resource
{
  
  public function listFoldersLocationsBucketsViewsLogs($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListLogsResponse::class);
  }
}


class_alias(FoldersLocationsBucketsViewsLogs::class, 'Google_Service_Logging_Resource_FoldersLocationsBucketsViewsLogs');
