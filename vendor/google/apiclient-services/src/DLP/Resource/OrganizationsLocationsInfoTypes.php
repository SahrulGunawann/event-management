<?php


namespace Google\Service\DLP\Resource;

use Google\Service\DLP\GooglePrivacyDlpV2ListInfoTypesResponse;


class OrganizationsLocationsInfoTypes extends \Google\Service\Resource
{
  
  public function listOrganizationsLocationsInfoTypes($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GooglePrivacyDlpV2ListInfoTypesResponse::class);
  }
}


class_alias(OrganizationsLocationsInfoTypes::class, 'Google_Service_DLP_Resource_OrganizationsLocationsInfoTypes');
