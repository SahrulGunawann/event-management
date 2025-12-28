<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\VideoAbuseReportReasonListResponse;


class VideoAbuseReportReasons extends \Google\Service\Resource
{
  
  public function listVideoAbuseReportReasons($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], VideoAbuseReportReasonListResponse::class);
  }
}


class_alias(VideoAbuseReportReasons::class, 'Google_Service_YouTube_Resource_VideoAbuseReportReasons');
