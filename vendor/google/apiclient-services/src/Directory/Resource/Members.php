<?php


namespace Google\Service\Directory\Resource;

use Google\Service\Directory\Member;
use Google\Service\Directory\Members as MembersModel;
use Google\Service\Directory\MembersHasMember;


class Members extends \Google\Service\Resource
{
  
  public function delete($groupKey, $memberKey, $optParams = [])
  {
    $params = ['groupKey' => $groupKey, 'memberKey' => $memberKey];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($groupKey, $memberKey, $optParams = [])
  {
    $params = ['groupKey' => $groupKey, 'memberKey' => $memberKey];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Member::class);
  }
  
  public function hasMember($groupKey, $memberKey, $optParams = [])
  {
    $params = ['groupKey' => $groupKey, 'memberKey' => $memberKey];
    $params = array_merge($params, $optParams);
    return $this->call('hasMember', [$params], MembersHasMember::class);
  }
  
  public function insert($groupKey, Member $postBody, $optParams = [])
  {
    $params = ['groupKey' => $groupKey, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Member::class);
  }
  
  public function listMembers($groupKey, $optParams = [])
  {
    $params = ['groupKey' => $groupKey];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], MembersModel::class);
  }
  
  public function patch($groupKey, $memberKey, Member $postBody, $optParams = [])
  {
    $params = ['groupKey' => $groupKey, 'memberKey' => $memberKey, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Member::class);
  }
  
  public function update($groupKey, $memberKey, Member $postBody, $optParams = [])
  {
    $params = ['groupKey' => $groupKey, 'memberKey' => $memberKey, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Member::class);
  }
}


class_alias(Members::class, 'Google_Service_Directory_Resource_Members');
