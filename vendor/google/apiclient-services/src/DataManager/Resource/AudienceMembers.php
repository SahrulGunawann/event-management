<?php


namespace Google\Service\DataManager\Resource;

use Google\Service\DataManager\IngestAudienceMembersRequest;
use Google\Service\DataManager\IngestAudienceMembersResponse;
use Google\Service\DataManager\RemoveAudienceMembersRequest;
use Google\Service\DataManager\RemoveAudienceMembersResponse;


class AudienceMembers extends \Google\Service\Resource
{
  
  public function ingest(IngestAudienceMembersRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('ingest', [$params], IngestAudienceMembersResponse::class);
  }
  
  public function remove(RemoveAudienceMembersRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('remove', [$params], RemoveAudienceMembersResponse::class);
  }
}


class_alias(AudienceMembers::class, 'Google_Service_DataManager_Resource_AudienceMembers');
