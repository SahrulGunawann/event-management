<?php


namespace Google\Service\AnalyticsReporting\Resource;

use Google\Service\AnalyticsReporting\SearchUserActivityRequest;
use Google\Service\AnalyticsReporting\SearchUserActivityResponse;


class UserActivity extends \Google\Service\Resource
{
  
  public function search(SearchUserActivityRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('search', [$params], SearchUserActivityResponse::class);
  }
}


class_alias(UserActivity::class, 'Google_Service_AnalyticsReporting_Resource_UserActivity');
