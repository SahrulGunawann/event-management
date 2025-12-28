<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\CommentThread;


class YoutubeV3 extends \Google\Service\Resource
{
  
  public function updateCommentThreads(CommentThread $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateCommentThreads', [$params], CommentThread::class);
  }
}


class_alias(YoutubeV3::class, 'Google_Service_YouTube_Resource_YoutubeV3');
