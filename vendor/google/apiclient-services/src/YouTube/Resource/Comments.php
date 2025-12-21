<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\Comment;
use Google\Service\YouTube\CommentListResponse;


class Comments extends \Google\Service\Resource
{
  
  public function delete($id, $optParams = [])
  {
    $params = ['id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function insert($part, Comment $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Comment::class);
  }
  
  public function listComments($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], CommentListResponse::class);
  }
  
  public function markAsSpam($id, $optParams = [])
  {
    $params = ['id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('markAsSpam', [$params]);
  }
  
  public function setModerationStatus($id, $moderationStatus, $optParams = [])
  {
    $params = ['id' => $id, 'moderationStatus' => $moderationStatus];
    $params = array_merge($params, $optParams);
    return $this->call('setModerationStatus', [$params]);
  }
  
  public function update($part, Comment $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Comment::class);
  }
}


class_alias(Comments::class, 'Google_Service_YouTube_Resource_Comments');
