<?php


namespace Google\Service\NetworkServices;

class AuthzExtension extends \Google\Collection
{
  
  public const LOAD_BALANCING_SCHEME_LOAD_BALANCING_SCHEME_UNSPECIFIED = 'LOAD_BALANCING_SCHEME_UNSPECIFIED';
  
  public const LOAD_BALANCING_SCHEME_INTERNAL_MANAGED = 'INTERNAL_MANAGED';
  
  public const LOAD_BALANCING_SCHEME_EXTERNAL_MANAGED = 'EXTERNAL_MANAGED';
  
  public const WIRE_FORMAT_WIRE_FORMAT_UNSPECIFIED = 'WIRE_FORMAT_UNSPECIFIED';
  
  public const WIRE_FORMAT_EXT_PROC_GRPC = 'EXT_PROC_GRPC';
  
  public const WIRE_FORMAT_EXT_AUTHZ_GRPC = 'EXT_AUTHZ_GRPC';
  protected $collection_key = 'forwardHeaders';
  
  public $authority;
  
  public $createTime;
  
  public $description;
  
  public $failOpen;
  
  public $forwardHeaders;
  
  public $labels;
  
  public $loadBalancingScheme;
  
  public $metadata;
  
  public $name;
  
  public $service;
  
  public $timeout;
  
  public $updateTime;
  
  public $wireFormat;

  
  public function setAuthority($authority)
  {
    $this->authority = $authority;
  }
  
  public function getAuthority()
  {
    return $this->authority;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setFailOpen($failOpen)
  {
    $this->failOpen = $failOpen;
  }
  
  public function getFailOpen()
  {
    return $this->failOpen;
  }
  
  public function setForwardHeaders($forwardHeaders)
  {
    $this->forwardHeaders = $forwardHeaders;
  }
  
  public function getForwardHeaders()
  {
    return $this->forwardHeaders;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLoadBalancingScheme($loadBalancingScheme)
  {
    $this->loadBalancingScheme = $loadBalancingScheme;
  }
  
  public function getLoadBalancingScheme()
  {
    return $this->loadBalancingScheme;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
  
  public function setTimeout($timeout)
  {
    $this->timeout = $timeout;
  }
  
  public function getTimeout()
  {
    return $this->timeout;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setWireFormat($wireFormat)
  {
    $this->wireFormat = $wireFormat;
  }
  
  public function getWireFormat()
  {
    return $this->wireFormat;
  }
}


class_alias(AuthzExtension::class, 'Google_Service_NetworkServices_AuthzExtension');
