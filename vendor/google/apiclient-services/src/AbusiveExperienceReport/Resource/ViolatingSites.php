<?php


namespace Google\Service\AbusiveExperienceReport\Resource;

use Google\Service\AbusiveExperienceReport\ViolatingSitesResponse;


class ViolatingSites extends \Google\Service\Resource
{
  
  public function listViolatingSites($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ViolatingSitesResponse::class);
  }
}


class_alias(ViolatingSites::class, 'Google_Service_AbusiveExperienceReport_Resource_ViolatingSites');
