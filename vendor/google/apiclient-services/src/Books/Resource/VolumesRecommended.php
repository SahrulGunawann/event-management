<?php


namespace Google\Service\Books\Resource;

use Google\Service\Books\BooksVolumesRecommendedRateResponse;
use Google\Service\Books\Volumes as VolumesModel;


class VolumesRecommended extends \Google\Service\Resource
{
  
  public function listVolumesRecommended($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], VolumesModel::class);
  }
  
  public function rate($rating, $volumeId, $optParams = [])
  {
    $params = ['rating' => $rating, 'volumeId' => $volumeId];
    $params = array_merge($params, $optParams);
    return $this->call('rate', [$params], BooksVolumesRecommendedRateResponse::class);
  }
}


class_alias(VolumesRecommended::class, 'Google_Service_Books_Resource_VolumesRecommended');
