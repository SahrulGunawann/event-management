<?php


namespace Google\Service\DLP\Resource;

use Google\Service\DLP\GooglePrivacyDlpV2FileStoreDataProfile;
use Google\Service\DLP\GooglePrivacyDlpV2ListFileStoreDataProfilesResponse;
use Google\Service\DLP\GoogleProtobufEmpty;


class OrganizationsLocationsFileStoreDataProfiles extends \Google\Service\Resource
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
    return $this->call('get', [$params], GooglePrivacyDlpV2FileStoreDataProfile::class);
  }
  
  public function listOrganizationsLocationsFileStoreDataProfiles($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GooglePrivacyDlpV2ListFileStoreDataProfilesResponse::class);
  }
}


class_alias(OrganizationsLocationsFileStoreDataProfiles::class, 'Google_Service_DLP_Resource_OrganizationsLocationsFileStoreDataProfiles');
