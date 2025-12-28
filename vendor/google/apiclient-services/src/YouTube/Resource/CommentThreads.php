<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\CommentThread;
use Google\Service\YouTube\CommentThreadListResponse;


class CommentThreads extends \Google\Service\Resource
{
  
  public function insert($part, CommentThread $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], CommentThread::class);
  }
  
  public function listCommentThreads($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], CommentThreadListResponse::class);
  }
}


class_alias(CommentThreads::class, 'Google_Service_YouTube_Resource_CommentThreads');
