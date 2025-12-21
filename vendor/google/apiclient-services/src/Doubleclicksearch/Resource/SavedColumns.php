<?php


namespace Google\Service\Doubleclicksearch\Resource;

use Google\Service\Doubleclicksearch\SavedColumnList;


class SavedColumns extends \Google\Service\Resource
{
  
  public function listSavedColumns($agencyId, $advertiserId, $optParams = [])
  {
    $params = ['agencyId' => $agencyId, 'advertiserId' => $advertiserId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], SavedColumnList::class);
  }
}


class_alias(SavedColumns::class, 'Google_Service_Doubleclicksearch_Resource_SavedColumns');
