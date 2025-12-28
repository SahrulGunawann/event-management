<?php


namespace Google\Service\Games\Resource;

use Google\Service\Games\RevisionCheckResponse;


class Revisions extends \Google\Service\Resource
{
  
  public function check($clientRevision, $optParams = [])
  {
    $params = ['clientRevision' => $clientRevision];
    $params = array_merge($params, $optParams);
    return $this->call('check', [$params], RevisionCheckResponse::class);
  }
}


class_alias(Revisions::class, 'Google_Service_Games_Resource_Revisions');
