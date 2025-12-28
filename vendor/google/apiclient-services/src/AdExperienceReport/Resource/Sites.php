<?php


namespace Google\Service\AdExperienceReport\Resource;

use Google\Service\AdExperienceReport\SiteSummaryResponse;


class Sites extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], SiteSummaryResponse::class);
  }
}


class_alias(Sites::class, 'Google_Service_AdExperienceReport_Resource_Sites');
