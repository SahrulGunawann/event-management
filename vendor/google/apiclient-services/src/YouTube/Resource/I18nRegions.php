<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\I18nRegionListResponse;


class I18nRegions extends \Google\Service\Resource
{
  
  public function listI18nRegions($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], I18nRegionListResponse::class);
  }
}


class_alias(I18nRegions::class, 'Google_Service_YouTube_Resource_I18nRegions');
