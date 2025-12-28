<?php


namespace Google\Service\BinaryAuthorization;

class PlatformPolicy extends \Google\Model
{
  
  public $description;
  
  public $etag;
  protected $gkePolicyType = GkePolicy::class;
  protected $gkePolicyDataType = '';
  
  public $name;
  
  public $updateTime;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setGkePolicy(GkePolicy $gkePolicy)
  {
    $this->gkePolicy = $gkePolicy;
  }
  
  public function getGkePolicy()
  {
    return $this->gkePolicy;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(PlatformPolicy::class, 'Google_Service_BinaryAuthorization_PlatformPolicy');
