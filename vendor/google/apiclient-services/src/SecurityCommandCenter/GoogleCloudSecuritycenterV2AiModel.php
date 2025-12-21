<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2AiModel extends \Google\Model
{
  
  public const DEPLOYMENT_PLATFORM_DEPLOYMENT_PLATFORM_UNSPECIFIED = 'DEPLOYMENT_PLATFORM_UNSPECIFIED';
  
  public const DEPLOYMENT_PLATFORM_VERTEX_AI = 'VERTEX_AI';
  
  public const DEPLOYMENT_PLATFORM_GKE = 'GKE';
  
  public const DEPLOYMENT_PLATFORM_GCE = 'GCE';
  
  public const DEPLOYMENT_PLATFORM_FINE_TUNED_MODEL = 'FINE_TUNED_MODEL';
  
  public $deploymentPlatform;
  
  public $displayName;
  
  public $domain;
  
  public $library;
  
  public $location;
  
  public $name;
  
  public $publisher;
  
  public $usageCategory;

  
  public function setDeploymentPlatform($deploymentPlatform)
  {
    $this->deploymentPlatform = $deploymentPlatform;
  }
  
  public function getDeploymentPlatform()
  {
    return $this->deploymentPlatform;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setLibrary($library)
  {
    $this->library = $library;
  }
  
  public function getLibrary()
  {
    return $this->library;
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
  
  public function setPublisher($publisher)
  {
    $this->publisher = $publisher;
  }
  
  public function getPublisher()
  {
    return $this->publisher;
  }
  
  public function setUsageCategory($usageCategory)
  {
    $this->usageCategory = $usageCategory;
  }
  
  public function getUsageCategory()
  {
    return $this->usageCategory;
  }
}


class_alias(GoogleCloudSecuritycenterV2AiModel::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2AiModel');
