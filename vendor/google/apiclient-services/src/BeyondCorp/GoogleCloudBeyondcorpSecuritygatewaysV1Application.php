<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpSecuritygatewaysV1Application extends \Google\Collection
{
  
  public const SCHEMA_SCHEMA_UNSPECIFIED = 'SCHEMA_UNSPECIFIED';
  
  public const SCHEMA_PROXY_GATEWAY = 'PROXY_GATEWAY';
  
  public const SCHEMA_API_GATEWAY = 'API_GATEWAY';
  protected $collection_key = 'upstreams';
  
  public $createTime;
  
  public $displayName;
  protected $endpointMatchersType = GoogleCloudBeyondcorpSecuritygatewaysV1EndpointMatcher::class;
  protected $endpointMatchersDataType = 'array';
  
  public $name;
  
  public $schema;
  
  public $updateTime;
  protected $upstreamsType = GoogleCloudBeyondcorpSecuritygatewaysV1ApplicationUpstream::class;
  protected $upstreamsDataType = 'array';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEndpointMatchers($endpointMatchers)
  {
    $this->endpointMatchers = $endpointMatchers;
  }
  
  public function getEndpointMatchers()
  {
    return $this->endpointMatchers;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSchema($schema)
  {
    $this->schema = $schema;
  }
  
  public function getSchema()
  {
    return $this->schema;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUpstreams($upstreams)
  {
    $this->upstreams = $upstreams;
  }
  
  public function getUpstreams()
  {
    return $this->upstreams;
  }
}


class_alias(GoogleCloudBeyondcorpSecuritygatewaysV1Application::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpSecuritygatewaysV1Application');
