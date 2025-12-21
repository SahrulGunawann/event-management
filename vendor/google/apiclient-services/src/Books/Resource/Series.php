<?php


namespace Google\Service\Books\Resource;

use Google\Service\Books\Series as SeriesModel;


class Series extends \Google\Service\Resource
{
  
  public function get($seriesId, $optParams = [])
  {
    $params = ['series_id' => $seriesId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], SeriesModel::class);
  }
}


class_alias(Series::class, 'Google_Service_Books_Resource_Series');
