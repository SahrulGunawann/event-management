<?php


namespace Google\Service\AdExperienceReport\Resource;

use Google\Service\AdExperienceReport\ViolatingSitesResponse;


class ViolatingSites extends \Google\Service\Resource
{
  
  public function listViolatingSites($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ViolatingSitesResponse::class);
  }
}


class_alias(ViolatingSites::class, 'Google_Service_AdExperienceReport_Resource_ViolatingSites');
