<?php


namespace Google\Service\Blogger\Resource;

use Google\Service\Blogger\Comment;
use Google\Service\Blogger\CommentList;


class Comments extends \Google\Service\Resource
{
  
  public function approve($blogId, $postId, $commentId, $optParams = [])
  {
    $params = ['blogId' => $blogId, 'postId' => $postId, 'commentId' => $commentId];
    $params = array_merge($params, $optParams);
    return $this->call('approve', [$params], Comment::class);
  }
  
  public function delete($blogId, $postId, $commentId, $optParams = [])
  {
    $params = ['blogId' => $blogId, 'postId' => $postId, 'commentId' => $commentId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($blogId, $postId, $commentId, $optParams = [])
  {
    $params = ['blogId' => $blogId, 'postId' => $postId, 'commentId' => $commentId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Comment::class);
  }
  
  public function listComments($blogId, $postId, $optParams = [])
  {
    $params = ['blogId' => $blogId, 'postId' => $postId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], CommentList::class);
  }
  
  public function listByBlog($blogId, $optParams = [])
  {
    $params = ['blogId' => $blogId];
    $params = array_merge($params, $optParams);
    return $this->call('listByBlog', [$params], CommentList::class);
  }
  
  public function markAsSpam($blogId, $postId, $commentId, $optParams = [])
  {
    $params = ['blogId' => $blogId, 'postId' => $postId, 'commentId' => $commentId];
    $params = array_merge($params, $optParams);
    return $this->call('markAsSpam', [$params], Comment::class);
  }
  
  public function removeContent($blogId, $postId, $commentId, $optParams = [])
  {
    $params = ['blogId' => $blogId, 'postId' => $postId, 'commentId' => $commentId];
    $params = array_merge($params, $optParams);
    return $this->call('removeContent', [$params], Comment::class);
  }
}


class_alias(Comments::class, 'Google_Service_Blogger_Resource_Comments');
