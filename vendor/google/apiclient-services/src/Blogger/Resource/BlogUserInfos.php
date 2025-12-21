<?php


namespace Google\Service\Blogger\Resource;

use Google\Service\Blogger\BlogUserInfo;


class BlogUserInfos extends \Google\Service\Resource
{
  
  public function get($userId, $blogId, $optParams = [])
  {
    $params = ['userId' => $userId, 'blogId' => $blogId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], BlogUserInfo::class);
  }
}


class_alias(BlogUserInfos::class, 'Google_Service_Blogger_Resource_BlogUserInfos');
