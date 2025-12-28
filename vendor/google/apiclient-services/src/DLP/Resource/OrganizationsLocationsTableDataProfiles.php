<?php


namespace Google\Service\DLP\Resource;

use Google\Service\DLP\GooglePrivacyDlpV2ListTableDataProfilesResponse;
use Google\Service\DLP\GooglePrivacyDlpV2TableDataProfile;
use Google\Service\DLP\GoogleProtobufEmpty;


class OrganizationsLocationsTableDataProfiles extends \Google\Service\Resource
{
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleProtobufEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GooglePrivacyDlpV2TableDataProfile::class);
  }
  
  public function listOrganizationsLocationsTableDataProfiles($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GooglePrivacyDlpV2ListTableDataProfilesResponse::class);
  }
}


class_alias(OrganizationsLocationsTableDataProfiles::class, 'Google_Service_DLP_Resource_OrganizationsLocationsTableDataProfiles');
