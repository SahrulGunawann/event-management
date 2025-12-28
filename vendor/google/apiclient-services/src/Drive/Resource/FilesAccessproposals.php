<?php


namespace Google\Service\Drive\Resource;

use Google\Service\Drive\ListAccessProposalsResponse;


class FilesAccessproposals extends \Google\Service\Resource
{
  
  public function listFilesAccessproposals($fileId, $optParams = [])
  {
    $params = ['fileId' => $fileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAccessProposalsResponse::class);
  }
  
  public function resolve($fileId, $proposalId, $optParams = [])
  {
    $params = ['fileId' => $fileId, 'proposalId' => $proposalId];
    $params = array_merge($params, $optParams);
    return $this->call('resolve', [$params]);
  }
}


class_alias(FilesAccessproposals::class, 'Google_Service_Drive_Resource_FilesAccessproposals');
