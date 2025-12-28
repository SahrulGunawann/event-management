<?php


namespace Google\Service\CivicInfo\Resource;

use Google\Service\CivicInfo\CivicinfoApiprotosV2DivisionByAddressResponse;
use Google\Service\CivicInfo\CivicinfoApiprotosV2DivisionSearchResponse;


class Divisions extends \Google\Service\Resource
{
  
  public function queryDivisionByAddress($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('queryDivisionByAddress', [$params], CivicinfoApiprotosV2DivisionByAddressResponse::class);
  }
  
  public function search($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('search', [$params], CivicinfoApiprotosV2DivisionSearchResponse::class);
  }
}


class_alias(Divisions::class, 'Google_Service_CivicInfo_Resource_Divisions');
