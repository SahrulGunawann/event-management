<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\Video;
use Google\Service\YouTube\VideoAbuseReport;
use Google\Service\YouTube\VideoGetRatingResponse;
use Google\Service\YouTube\VideoListResponse;


class Videos extends \Google\Service\Resource
{
  
  public function delete($id, $optParams = [])
  {
    $params = ['id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function getRating($id, $optParams = [])
  {
    $params = ['id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('getRating', [$params], VideoGetRatingResponse::class);
  }
  
  public function insert($part, Video $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Video::class);
  }
  
  public function listVideos($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], VideoListResponse::class);
  }
  
  public function rate($id, $rating, $optParams = [])
  {
    $params = ['id' => $id, 'rating' => $rating];
    $params = array_merge($params, $optParams);
    return $this->call('rate', [$params]);
  }
  
  public function reportAbuse(VideoAbuseReport $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('reportAbuse', [$params]);
  }
  
  public function update($part, Video $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Video::class);
  }
}


class_alias(Videos::class, 'Google_Service_YouTube_Resource_Videos');
