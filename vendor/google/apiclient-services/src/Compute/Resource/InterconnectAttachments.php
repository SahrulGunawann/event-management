<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\InterconnectAttachment;
use Google\Service\Compute\InterconnectAttachmentAggregatedList;
use Google\Service\Compute\InterconnectAttachmentList;
use Google\Service\Compute\Operation;
use Google\Service\Compute\RegionSetLabelsRequest;


class InterconnectAttachments extends \Google\Service\Resource
{
  
  public function aggregatedList($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('aggregatedList', [$params], InterconnectAttachmentAggregatedList::class);
  }
  
  public function delete($project, $region, $interconnectAttachment, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'interconnectAttachment' => $interconnectAttachment];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $region, $interconnectAttachment, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'interconnectAttachment' => $interconnectAttachment];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], InterconnectAttachment::class);
  }
  
  public function insert($project, $region, InterconnectAttachment $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listInterconnectAttachments($project, $region, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], InterconnectAttachmentList::class);
  }
  
  public function patch($project, $region, $interconnectAttachment, InterconnectAttachment $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'interconnectAttachment' => $interconnectAttachment, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function setLabels($project, $region, $resource, RegionSetLabelsRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setLabels', [$params], Operation::class);
  }
}


class_alias(InterconnectAttachments::class, 'Google_Service_Compute_Resource_InterconnectAttachments');
