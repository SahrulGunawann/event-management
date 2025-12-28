<?php


namespace Google\Service\AbusiveExperienceReport\Resource;

use Google\Service\AbusiveExperienceReport\SiteSummaryResponse;


class Sites extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], SiteSummaryResponse::class);
  }
}


class_alias(Sites::class, 'Google_Service_AbusiveExperienceReport_Resource_Sites');
