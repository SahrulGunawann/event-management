<?php


namespace Google\Service\GKEHub;

class KubernetesResource extends \Google\Collection
{
  protected $collection_key = 'membershipResources';
  protected $connectResourcesType = ResourceManifest::class;
  protected $connectResourcesDataType = 'array';
  
  public $membershipCrManifest;
  protected $membershipResourcesType = ResourceManifest::class;
  protected $membershipResourcesDataType = 'array';
  protected $resourceOptionsType = ResourceOptions::class;
  protected $resourceOptionsDataType = '';

  
  public function setConnectResources($connectResources)
  {
    $this->connectResources = $connectResources;
  }
  
  public function getConnectResources()
  {
    return $this->connectResources;
  }
  
  public function setMembershipCrManifest($membershipCrManifest)
  {
    $this->membershipCrManifest = $membershipCrManifest;
  }
  
  public function getMembershipCrManifest()
  {
    return $this->membershipCrManifest;
  }
  
  public function setMembershipResources($membershipResources)
  {
    $this->membershipResources = $membershipResources;
  }
  
  public function getMembershipResources()
  {
    return $this->membershipResources;
  }
  
  public function setResourceOptions(ResourceOptions $resourceOptions)
  {
    $this->resourceOptions = $resourceOptions;
  }
  
  public function getResourceOptions()
  {
    return $this->resourceOptions;
  }
}


class_alias(KubernetesResource::class, 'Google_Service_GKEHub_KubernetesResource');
