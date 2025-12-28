<?php


namespace Google\Service\Blogger\Resource;

use Google\Service\Blogger\PostUserInfo;
use Google\Service\Blogger\PostUserInfosList;


class PostUserInfos extends \Google\Service\Resource
{
  
  public function get($userId, $blogId, $postId, $optParams = [])
  {
    $params = ['userId' => $userId, 'blogId' => $blogId, 'postId' => $postId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], PostUserInfo::class);
  }
  
  public function listPostUserInfos($userId, $blogId, $optParams = [])
  {
    $params = ['userId' => $userId, 'blogId' => $blogId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], PostUserInfosList::class);
  }
}


class_alias(PostUserInfos::class, 'Google_Service_Blogger_Resource_PostUserInfos');
