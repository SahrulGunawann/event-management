<?php


namespace Google\Service\PubsubLite\Resource;

use Google\Service\PubsubLite\CommitCursorRequest;
use Google\Service\PubsubLite\CommitCursorResponse;


class CursorProjectsLocationsSubscriptions extends \Google\Service\Resource
{
  
  public function commitCursor($subscription, CommitCursorRequest $postBody, $optParams = [])
  {
    $params = ['subscription' => $subscription, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('commitCursor', [$params], CommitCursorResponse::class);
  }
}


class_alias(CursorProjectsLocationsSubscriptions::class, 'Google_Service_PubsubLite_Resource_CursorProjectsLocationsSubscriptions');
