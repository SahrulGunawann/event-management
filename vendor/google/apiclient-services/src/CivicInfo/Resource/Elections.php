<?php


namespace Google\Service\CivicInfo\Resource;

use Google\Service\CivicInfo\CivicinfoApiprotosV2ElectionsQueryResponse;
use Google\Service\CivicInfo\CivicinfoApiprotosV2VoterInfoResponse;


class Elections extends \Google\Service\Resource
{
  
  public function electionQuery($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('electionQuery', [$params], CivicinfoApiprotosV2ElectionsQueryResponse::class);
  }
  
  public function voterInfoQuery($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('voterInfoQuery', [$params], CivicinfoApiprotosV2VoterInfoResponse::class);
  }
}


class_alias(Elections::class, 'Google_Service_CivicInfo_Resource_Elections');
