<?php


namespace Google\Service\ApigeeRegistry;

class Api extends \Google\Model
{
  
  public $annotations;
  
  public $availability;
  
  public $createTime;
  
  public $description;
  
  public $displayName;
  
  public $labels;
  
  public $name;
  
  public $recommendedDeployment;
  
  public $recommendedVersion;
  
  public $updateTime;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setAvailability($availability)
  {
    $this->availability = $availability;
  }
  
  public function getAvailability()
  {
    return $this->availability;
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
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRecommendedDeployment($recommendedDeployment)
  {
    $this->recommendedDeployment = $recommendedDeployment;
  }
  
  public function getRecommendedDeployment()
  {
    return $this->recommendedDeployment;
  }
  
  public function setRecommendedVersion($recommendedVersion)
  {
    $this->recommendedVersion = $recommendedVersion;
  }
  
  public function getRecommendedVersion()
  {
    return $this->recommendedVersion;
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


class_alias(Api::class, 'Google_Service_ApigeeRegistry_Api');
