<?php


namespace Google\Service\Books\Resource;

use Google\Service\Books\Seriesmembership as SeriesmembershipModel;


class SeriesMembership extends \Google\Service\Resource
{
  
  public function get($seriesId, $optParams = [])
  {
    $params = ['series_id' => $seriesId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], SeriesmembershipModel::class);
  }
}


class_alias(SeriesMembership::class, 'Google_Service_Books_Resource_SeriesMembership');
