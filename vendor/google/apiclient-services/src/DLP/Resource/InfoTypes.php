<?php


namespace Google\Service\DLP\Resource;

use Google\Service\DLP\GooglePrivacyDlpV2ListInfoTypesResponse;


class InfoTypes extends \Google\Service\Resource
{
  
  public function listInfoTypes($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GooglePrivacyDlpV2ListInfoTypesResponse::class);
  }
}


class_alias(InfoTypes::class, 'Google_Service_DLP_Resource_InfoTypes');
