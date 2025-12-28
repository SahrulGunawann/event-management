<?php


namespace Google\Service\Games\Resource;

use Google\Service\Games\GeneratePlayGroupingApiTokenResponse;
use Google\Service\Games\GenerateRecallPlayGroupingApiTokenResponse;


class Accesstokens extends \Google\Service\Resource
{
  
  public function generatePlayGroupingApiToken($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('generatePlayGroupingApiToken', [$params], GeneratePlayGroupingApiTokenResponse::class);
  }
  
  public function generateRecallPlayGroupingApiToken($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('generateRecallPlayGroupingApiToken', [$params], GenerateRecallPlayGroupingApiTokenResponse::class);
  }
}


class_alias(Accesstokens::class, 'Google_Service_Games_Resource_Accesstokens');
