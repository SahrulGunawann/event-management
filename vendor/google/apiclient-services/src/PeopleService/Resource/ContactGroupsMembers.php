<?php


namespace Google\Service\PeopleService\Resource;

use Google\Service\PeopleService\ModifyContactGroupMembersRequest;
use Google\Service\PeopleService\ModifyContactGroupMembersResponse;


class ContactGroupsMembers extends \Google\Service\Resource
{
  
  public function modify($resourceName, ModifyContactGroupMembersRequest $postBody, $optParams = [])
  {
    $params = ['resourceName' => $resourceName, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('modify', [$params], ModifyContactGroupMembersResponse::class);
  }
}


class_alias(ContactGroupsMembers::class, 'Google_Service_PeopleService_Resource_ContactGroupsMembers');
