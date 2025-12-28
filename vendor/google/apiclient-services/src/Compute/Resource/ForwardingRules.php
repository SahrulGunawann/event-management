<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\ForwardingRule;
use Google\Service\Compute\ForwardingRuleAggregatedList;
use Google\Service\Compute\ForwardingRuleList;
use Google\Service\Compute\Operation;
use Google\Service\Compute\RegionSetLabelsRequest;
use Google\Service\Compute\TargetReference;


class ForwardingRules extends \Google\Service\Resource
{
  
  public function aggregatedList($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('aggregatedList', [$params], ForwardingRuleAggregatedList::class);
  }
  
  public function delete($project, $region, $forwardingRule, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'forwardingRule' => $forwardingRule];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $region, $forwardingRule, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'forwardingRule' => $forwardingRule];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ForwardingRule::class);
  }
  
  public function insert($project, $region, ForwardingRule $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listForwardingRules($project, $region, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ForwardingRuleList::class);
  }
  
  public function patch($project, $region, $forwardingRule, ForwardingRule $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'forwardingRule' => $forwardingRule, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function setLabels($project, $region, $resource, RegionSetLabelsRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setLabels', [$params], Operation::class);
  }
  
  public function setTarget($project, $region, $forwardingRule, TargetReference $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'forwardingRule' => $forwardingRule, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setTarget', [$params], Operation::class);
  }
}


class_alias(ForwardingRules::class, 'Google_Service_Compute_Resource_ForwardingRules');
