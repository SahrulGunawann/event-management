<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV1ExposurePath extends \Google\Collection
{
  protected $collection_key = 'pathNodes';
  protected $edgesType = Edge::class;
  protected $edgesDataType = 'array';
  protected $exposedResourceType = GoogleCloudSecuritycenterV1ExposedResource::class;
  protected $exposedResourceDataType = '';
  
  public $name;
  protected $pathNodesType = PathNode::class;
  protected $pathNodesDataType = 'array';

  
  public function setEdges($edges)
  {
    $this->edges = $edges;
  }
  
  public function getEdges()
  {
    return $this->edges;
  }
  
  public function setExposedResource(GoogleCloudSecuritycenterV1ExposedResource $exposedResource)
  {
    $this->exposedResource = $exposedResource;
  }
  
  public function getExposedResource()
  {
    return $this->exposedResource;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPathNodes($pathNodes)
  {
    $this->pathNodes = $pathNodes;
  }
  
  public function getPathNodes()
  {
    return $this->pathNodes;
  }
}


class_alias(GoogleCloudSecuritycenterV1ExposurePath::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV1ExposurePath');
