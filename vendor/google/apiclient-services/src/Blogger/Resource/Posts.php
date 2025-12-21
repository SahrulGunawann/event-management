<?php


namespace Google\Service\Blogger\Resource;

use Google\Service\Blogger\Post;
use Google\Service\Blogger\PostList;


class Posts extends \Google\Service\Resource
{
  
  public function delete($blogId, $postId, $optParams = [])
  {
    $params = ['blogId' => $blogId, 'postId' => $postId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($blogId, $postId, $optParams = [])
  {
    $params = ['blogId' => $blogId, 'postId' => $postId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Post::class);
  }
  
  public function getByPath($blogId, $path, $optParams = [])
  {
    $params = ['blogId' => $blogId, 'path' => $path];
    $params = array_merge($params, $optParams);
    return $this->call('getByPath', [$params], Post::class);
  }
  
  public function insert($blogId, Post $postBody, $optParams = [])
  {
    $params = ['blogId' => $blogId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Post::class);
  }
  
  public function listPosts($blogId, $optParams = [])
  {
    $params = ['blogId' => $blogId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], PostList::class);
  }
  
  public function patch($blogId, $postId, Post $postBody, $optParams = [])
  {
    $params = ['blogId' => $blogId, 'postId' => $postId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Post::class);
  }
  
  public function publish($blogId, $postId, $optParams = [])
  {
    $params = ['blogId' => $blogId, 'postId' => $postId];
    $params = array_merge($params, $optParams);
    return $this->call('publish', [$params], Post::class);
  }
  
  public function revert($blogId, $postId, $optParams = [])
  {
    $params = ['blogId' => $blogId, 'postId' => $postId];
    $params = array_merge($params, $optParams);
    return $this->call('revert', [$params], Post::class);
  }
  
  public function search($blogId, $q, $optParams = [])
  {
    $params = ['blogId' => $blogId, 'q' => $q];
    $params = array_merge($params, $optParams);
    return $this->call('search', [$params], PostList::class);
  }
  
  public function update($blogId, $postId, Post $postBody, $optParams = [])
  {
    $params = ['blogId' => $blogId, 'postId' => $postId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Post::class);
  }
}


class_alias(Posts::class, 'Google_Service_Blogger_Resource_Posts');
