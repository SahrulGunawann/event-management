<?php


namespace Google\Service\CivicInfo\Resource;

use Google\Service\CivicInfo\CivicinfoApiprotosV2RepresentativeInfoData;
use Google\Service\CivicInfo\CivicinfoApiprotosV2RepresentativeInfoResponse;


class Representatives extends \Google\Service\Resource
{
  
  public function representativeInfoByAddress($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('representativeInfoByAddress', [$params], CivicinfoApiprotosV2RepresentativeInfoResponse::class);
  }
  
  public function representativeInfoByDivision($ocdId, $optParams = [])
  {
    $params = ['ocdId' => $ocdId];
    $params = array_merge($params, $optParams);
    return $this->call('representativeInfoByDivision', [$params], CivicinfoApiprotosV2RepresentativeInfoData::class);
  }
}


class_alias(Representatives::class, 'Google_Service_CivicInfo_Resource_Representatives');
