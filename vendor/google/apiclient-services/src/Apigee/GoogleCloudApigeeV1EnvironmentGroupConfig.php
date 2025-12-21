<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1EnvironmentGroupConfig extends \Google\Collection
{
  protected $collection_key = 'routingRules';
  protected $endpointChainingRulesType = GoogleCloudApigeeV1EndpointChainingRule::class;
  protected $endpointChainingRulesDataType = 'array';
  
  public $hostnames;
  
  public $location;
  
  public $name;
  
  public $revisionId;
  protected $routingRulesType = GoogleCloudApigeeV1RoutingRule::class;
  protected $routingRulesDataType = 'array';
  
  public $uid;

  
  public function setEndpointChainingRules($endpointChainingRules)
  {
    $this->endpointChainingRules = $endpointChainingRules;
  }
  
  public function getEndpointChainingRules()
  {
    return $this->endpointChainingRules;
  }
  
  public function setHostnames($hostnames)
  {
    $this->hostnames = $hostnames;
  }
  
  public function getHostnames()
  {
    return $this->hostnames;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
  }
  
  public function setRoutingRules($routingRules)
  {
    $this->routingRules = $routingRules;
  }
  
  public function getRoutingRules()
  {
    return $this->routingRules;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
}


class_alias(GoogleCloudApigeeV1EnvironmentGroupConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1EnvironmentGroupConfig');
