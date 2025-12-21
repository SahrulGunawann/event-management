<?php


namespace Google\Service\Drive\Resource;

use Google\Service\Drive\Reply;
use Google\Service\Drive\ReplyList;


class Replies extends \Google\Service\Resource
{
  
  public function create($fileId, $commentId, Reply $postBody, $optParams = [])
  {
    $params = ['fileId' => $fileId, 'commentId' => $commentId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Reply::class);
  }
  
  public function delete($fileId, $commentId, $replyId, $optParams = [])
  {
    $params = ['fileId' => $fileId, 'commentId' => $commentId, 'replyId' => $replyId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($fileId, $commentId, $replyId, $optParams = [])
  {
    $params = ['fileId' => $fileId, 'commentId' => $commentId, 'replyId' => $replyId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Reply::class);
  }
  
  public function listReplies($fileId, $commentId, $optParams = [])
  {
    $params = ['fileId' => $fileId, 'commentId' => $commentId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ReplyList::class);
  }
  
  public function update($fileId, $commentId, $replyId, Reply $postBody, $optParams = [])
  {
    $params = ['fileId' => $fileId, 'commentId' => $commentId, 'replyId' => $replyId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Reply::class);
  }
}


class_alias(Replies::class, 'Google_Service_Drive_Resource_Replies');
