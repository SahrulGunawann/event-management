<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\MemberListResponse;


class Members extends \Google\Service\Resource
{
  
  public function listMembers($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], MemberListResponse::class);
  }
}


class_alias(Members::class, 'Google_Service_YouTube_Resource_Members');
