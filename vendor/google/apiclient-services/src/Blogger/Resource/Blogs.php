<?php


namespace Google\Service\Blogger\Resource;

use Google\Service\Blogger\Blog;
use Google\Service\Blogger\BlogList;


class Blogs extends \Google\Service\Resource
{
  
  public function get($blogId, $optParams = [])
  {
    $params = ['blogId' => $blogId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Blog::class);
  }
  
  public function getByUrl($url, $optParams = [])
  {
    $params = ['url' => $url];
    $params = array_merge($params, $optParams);
    return $this->call('getByUrl', [$params], Blog::class);
  }
  
  public function listByUser($userId, $optParams = [])
  {
    $params = ['userId' => $userId];
    $params = array_merge($params, $optParams);
    return $this->call('listByUser', [$params], BlogList::class);
  }
}


class_alias(Blogs::class, 'Google_Service_Blogger_Resource_Blogs');
