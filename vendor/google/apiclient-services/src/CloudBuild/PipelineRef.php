<?php


namespace Google\Service\CloudBuild;

class PipelineRef extends \Google\Collection
{
  
  public const RESOLVER_RESOLVER_NAME_UNSPECIFIED = 'RESOLVER_NAME_UNSPECIFIED';
  
  public const RESOLVER_BUNDLES = 'BUNDLES';
  
  public const RESOLVER_GCB_REPO = 'GCB_REPO';
  
  public const RESOLVER_GIT = 'GIT';
  
  public const RESOLVER_DEVELOPER_CONNECT = 'DEVELOPER_CONNECT';
  
  public const RESOLVER_DEFAULT = 'DEFAULT';
  protected $collection_key = 'params';
  
  public $name;
  protected $paramsType = Param::class;
  protected $paramsDataType = 'array';
  
  public $resolver;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParams($params)
  {
    $this->params = $params;
  }
  
  public function getParams()
  {
    return $this->params;
  }
  
  public function setResolver($resolver)
  {
    $this->resolver = $resolver;
  }
  
  public function getResolver()
  {
    return $this->resolver;
  }
}


class_alias(PipelineRef::class, 'Google_Service_CloudBuild_PipelineRef');
