<?php


namespace Google\Service\StreetViewPublish\Resource;

use Google\Service\StreetViewPublish\ListPhotoSequencesResponse;


class PhotoSequences extends \Google\Service\Resource
{
  
  public function listPhotoSequences($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListPhotoSequencesResponse::class);
  }
}


class_alias(PhotoSequences::class, 'Google_Service_StreetViewPublish_Resource_PhotoSequences');
