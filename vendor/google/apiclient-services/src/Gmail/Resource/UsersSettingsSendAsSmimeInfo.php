<?php


namespace Google\Service\Gmail\Resource;

use Google\Service\Gmail\ListSmimeInfoResponse;
use Google\Service\Gmail\SmimeInfo;


class UsersSettingsSendAsSmimeInfo extends \Google\Service\Resource
{
  
  public function delete($userId, $sendAsEmail, $id, $optParams = [])
  {
    $params = ['userId' => $userId, 'sendAsEmail' => $sendAsEmail, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($userId, $sendAsEmail, $id, $optParams = [])
  {
    $params = ['userId' => $userId, 'sendAsEmail' => $sendAsEmail, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], SmimeInfo::class);
  }
  
  public function insert($userId, $sendAsEmail, SmimeInfo $postBody, $optParams = [])
  {
    $params = ['userId' => $userId, 'sendAsEmail' => $sendAsEmail, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], SmimeInfo::class);
  }
  
  public function listUsersSettingsSendAsSmimeInfo($userId, $sendAsEmail, $optParams = [])
  {
    $params = ['userId' => $userId, 'sendAsEmail' => $sendAsEmail];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListSmimeInfoResponse::class);
  }
  
  public function setDefault($userId, $sendAsEmail, $id, $optParams = [])
  {
    $params = ['userId' => $userId, 'sendAsEmail' => $sendAsEmail, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('setDefault', [$params]);
  }
}


class_alias(UsersSettingsSendAsSmimeInfo::class, 'Google_Service_Gmail_Resource_UsersSettingsSendAsSmimeInfo');
