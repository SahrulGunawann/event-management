<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Commitment;
use Google\Service\Compute\CommitmentAggregatedList;
use Google\Service\Compute\CommitmentList;
use Google\Service\Compute\Operation;


class RegionCommitments extends \Google\Service\Resource
{
  
  public function aggregatedList($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('aggregatedList', [$params], CommitmentAggregatedList::class);
  }
  
  public function get($project, $region, $commitment, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'commitment' => $commitment];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Commitment::class);
  }
  
  public function insert($project, $region, Commitment $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listRegionCommitments($project, $region, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], CommitmentList::class);
  }
  
  public function update($project, $region, $commitment, Commitment $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'commitment' => $commitment, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Operation::class);
  }
}


class_alias(RegionCommitments::class, 'Google_Service_Compute_Resource_RegionCommitments');
