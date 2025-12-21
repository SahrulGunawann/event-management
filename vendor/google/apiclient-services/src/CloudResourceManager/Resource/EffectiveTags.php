<?php


namespace Google\Service\CloudResourceManager\Resource;

use Google\Service\CloudResourceManager\ListEffectiveTagsResponse;


class EffectiveTags extends \Google\Service\Resource
{
  
  public function listEffectiveTags($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListEffectiveTagsResponse::class);
  }
}


class_alias(EffectiveTags::class, 'Google_Service_CloudResourceManager_Resource_EffectiveTags');
