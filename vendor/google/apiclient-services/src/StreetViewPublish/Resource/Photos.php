<?php


namespace Google\Service\StreetViewPublish\Resource;

use Google\Service\StreetViewPublish\BatchDeletePhotosRequest;
use Google\Service\StreetViewPublish\BatchDeletePhotosResponse;
use Google\Service\StreetViewPublish\BatchGetPhotosResponse;
use Google\Service\StreetViewPublish\BatchUpdatePhotosRequest;
use Google\Service\StreetViewPublish\BatchUpdatePhotosResponse;
use Google\Service\StreetViewPublish\ListPhotosResponse;


class Photos extends \Google\Service\Resource
{
  
  public function batchDelete(BatchDeletePhotosRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchDelete', [$params], BatchDeletePhotosResponse::class);
  }
  
  public function batchGet($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('batchGet', [$params], BatchGetPhotosResponse::class);
  }
  
  public function batchUpdate(BatchUpdatePhotosRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchUpdate', [$params], BatchUpdatePhotosResponse::class);
  }
  
  public function listPhotos($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListPhotosResponse::class);
  }
}


class_alias(Photos::class, 'Google_Service_StreetViewPublish_Resource_Photos');
