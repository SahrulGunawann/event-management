<?php


namespace Google\Service\Compute;

class PublicAdvertisedPrefixPublicDelegatedPrefix extends \Google\Model
{
  
  public $ipRange;
  
  public $name;
  
  public $project;
  
  public $region;
  
  public $status;

  
  public function setIpRange($ipRange)
  {
    $this->ipRange = $ipRange;
  }
  
  public function getIpRange()
  {
    return $this->ipRange;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProject($project)
  {
    $this->project = $project;
  }
  
  public function getProject()
  {
    return $this->project;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(PublicAdvertisedPrefixPublicDelegatedPrefix::class, 'Google_Service_Compute_PublicAdvertisedPrefixPublicDelegatedPrefix');
