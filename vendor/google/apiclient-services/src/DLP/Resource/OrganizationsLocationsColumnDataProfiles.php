<?php


namespace Google\Service\DLP\Resource;

use Google\Service\DLP\GooglePrivacyDlpV2ColumnDataProfile;
use Google\Service\DLP\GooglePrivacyDlpV2ListColumnDataProfilesResponse;


class OrganizationsLocationsColumnDataProfiles extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GooglePrivacyDlpV2ColumnDataProfile::class);
  }
  
  public function listOrganizationsLocationsColumnDataProfiles($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GooglePrivacyDlpV2ListColumnDataProfilesResponse::class);
  }
}


class_alias(OrganizationsLocationsColumnDataProfiles::class, 'Google_Service_DLP_Resource_OrganizationsLocationsColumnDataProfiles');
