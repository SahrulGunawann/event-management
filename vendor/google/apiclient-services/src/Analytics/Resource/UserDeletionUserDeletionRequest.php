<?php


namespace Google\Service\Analytics\Resource;

use Google\Service\Analytics\UserDeletionRequest;


class UserDeletionUserDeletionRequest extends \Google\Service\Resource
{
  
  public function upsert(UserDeletionRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('upsert', [$params], UserDeletionRequest::class);
  }
}


class_alias(UserDeletionUserDeletionRequest::class, 'Google_Service_Analytics_Resource_UserDeletionUserDeletionRequest');
