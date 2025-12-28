<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\ForwardingRule;
use Google\Service\Compute\ForwardingRuleList;
use Google\Service\Compute\GlobalSetLabelsRequest;
use Google\Service\Compute\Operation;
use Google\Service\Compute\TargetReference;


class GlobalForwardingRules extends \Google\Service\Resource
{
  
  public function delete($project, $forwardingRule, $optParams = [])
  {
    $params = ['project' => $project, 'forwardingRule' => $forwardingRule];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $forwardingRule, $optParams = [])
  {
    $params = ['project' => $project, 'forwardingRule' => $forwardingRule];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ForwardingRule::class);
  }
  
  public function insert($project, ForwardingRule $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listGlobalForwardingRules($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ForwardingRuleList::class);
  }
  
  public function patch($project, $forwardingRule, ForwardingRule $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'forwardingRule' => $forwardingRule, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function setLabels($project, $resource, GlobalSetLabelsRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setLabels', [$params], Operation::class);
  }
  
  public function setTarget($project, $forwardingRule, TargetReference $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'forwardingRule' => $forwardingRule, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setTarget', [$params], Operation::class);
  }
}


class_alias(GlobalForwardingRules::class, 'Google_Service_Compute_Resource_GlobalForwardingRules');
