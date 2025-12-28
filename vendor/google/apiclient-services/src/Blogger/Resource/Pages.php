<?php


namespace Google\Service\Blogger\Resource;

use Google\Service\Blogger\Page;
use Google\Service\Blogger\PageList;


class Pages extends \Google\Service\Resource
{
  
  public function delete($blogId, $pageId, $optParams = [])
  {
    $params = ['blogId' => $blogId, 'pageId' => $pageId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($blogId, $pageId, $optParams = [])
  {
    $params = ['blogId' => $blogId, 'pageId' => $pageId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Page::class);
  }
  
  public function insert($blogId, Page $postBody, $optParams = [])
  {
    $params = ['blogId' => $blogId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Page::class);
  }
  
  public function listPages($blogId, $optParams = [])
  {
    $params = ['blogId' => $blogId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], PageList::class);
  }
  
  public function patch($blogId, $pageId, Page $postBody, $optParams = [])
  {
    $params = ['blogId' => $blogId, 'pageId' => $pageId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Page::class);
  }
  
  public function publish($blogId, $pageId, $optParams = [])
  {
    $params = ['blogId' => $blogId, 'pageId' => $pageId];
    $params = array_merge($params, $optParams);
    return $this->call('publish', [$params], Page::class);
  }
  
  public function revert($blogId, $pageId, $optParams = [])
  {
    $params = ['blogId' => $blogId, 'pageId' => $pageId];
    $params = array_merge($params, $optParams);
    return $this->call('revert', [$params], Page::class);
  }
  
  public function update($blogId, $pageId, Page $postBody, $optParams = [])
  {
    $params = ['blogId' => $blogId, 'pageId' => $pageId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Page::class);
  }
}


class_alias(Pages::class, 'Google_Service_Blogger_Resource_Pages');
