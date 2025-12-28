<?php


namespace Google\Service\PlayGrouping\Resource;

use Google\Service\PlayGrouping\CreateOrUpdateTagsRequest;
use Google\Service\PlayGrouping\CreateOrUpdateTagsResponse;


class AppsTokensTags extends \Google\Service\Resource
{
  
  public function createOrUpdate($appPackage, $token, CreateOrUpdateTagsRequest $postBody, $optParams = [])
  {
    $params = ['appPackage' => $appPackage, 'token' => $token, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('createOrUpdate', [$params], CreateOrUpdateTagsResponse::class);
  }
}


class_alias(AppsTokensTags::class, 'Google_Service_PlayGrouping_Resource_AppsTokensTags');
