<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\GlobalSetLabelsRequest;
use Google\Service\Compute\Interconnect;
use Google\Service\Compute\InterconnectList;
use Google\Service\Compute\InterconnectsGetDiagnosticsResponse;
use Google\Service\Compute\InterconnectsGetMacsecConfigResponse;
use Google\Service\Compute\Operation;


class Interconnects extends \Google\Service\Resource
{
  
  public function delete($project, $interconnect, $optParams = [])
  {
    $params = ['project' => $project, 'interconnect' => $interconnect];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $interconnect, $optParams = [])
  {
    $params = ['project' => $project, 'interconnect' => $interconnect];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Interconnect::class);
  }
  
  public function getDiagnostics($project, $interconnect, $optParams = [])
  {
    $params = ['project' => $project, 'interconnect' => $interconnect];
    $params = array_merge($params, $optParams);
    return $this->call('getDiagnostics', [$params], InterconnectsGetDiagnosticsResponse::class);
  }
  
  public function getMacsecConfig($project, $interconnect, $optParams = [])
  {
    $params = ['project' => $project, 'interconnect' => $interconnect];
    $params = array_merge($params, $optParams);
    return $this->call('getMacsecConfig', [$params], InterconnectsGetMacsecConfigResponse::class);
  }
  
  public function insert($project, Interconnect $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listInterconnects($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], InterconnectList::class);
  }
  
  public function patch($project, $interconnect, Interconnect $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'interconnect' => $interconnect, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function setLabels($project, $resource, GlobalSetLabelsRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setLabels', [$params], Operation::class);
  }
}


class_alias(Interconnects::class, 'Google_Service_Compute_Resource_Interconnects');
