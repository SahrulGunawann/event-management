<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2AccessReview extends \Google\Model
{
  
  public $group;
  
  public $name;
  
  public $ns;
  
  public $resource;
  
  public $subresource;
  
  public $verb;
  
  public $version;

  
  public function setGroup($group)
  {
    $this->group = $group;
  }
  
  public function getGroup()
  {
    return $this->group;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNs($ns)
  {
    $this->ns = $ns;
  }
  
  public function getNs()
  {
    return $this->ns;
  }
  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
  
  public function setSubresource($subresource)
  {
    $this->subresource = $subresource;
  }
  
  public function getSubresource()
  {
    return $this->subresource;
  }
  
  public function setVerb($verb)
  {
    $this->verb = $verb;
  }
  
  public function getVerb()
  {
    return $this->verb;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(GoogleCloudSecuritycenterV2AccessReview::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2AccessReview');
