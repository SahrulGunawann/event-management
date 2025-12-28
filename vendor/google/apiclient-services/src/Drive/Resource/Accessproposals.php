<?php


namespace Google\Service\Drive\Resource;

use Google\Service\Drive\AccessProposal;
use Google\Service\Drive\ListAccessProposalsResponse;
use Google\Service\Drive\ResolveAccessProposalRequest;


class Accessproposals extends \Google\Service\Resource
{
  
  public function get($fileId, $proposalId, $optParams = [])
  {
    $params = ['fileId' => $fileId, 'proposalId' => $proposalId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], AccessProposal::class);
  }
  
  public function listAccessproposals($fileId, $optParams = [])
  {
    $params = ['fileId' => $fileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAccessProposalsResponse::class);
  }
  
  public function resolve($fileId, $proposalId, ResolveAccessProposalRequest $postBody, $optParams = [])
  {
    $params = ['fileId' => $fileId, 'proposalId' => $proposalId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('resolve', [$params]);
  }
}


class_alias(Accessproposals::class, 'Google_Service_Drive_Resource_Accessproposals');
