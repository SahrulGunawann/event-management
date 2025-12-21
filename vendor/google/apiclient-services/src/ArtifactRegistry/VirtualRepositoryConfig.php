<?php


namespace Google\Service\ArtifactRegistry;

class VirtualRepositoryConfig extends \Google\Collection
{
  protected $collection_key = 'upstreamPolicies';
  protected $upstreamPoliciesType = UpstreamPolicy::class;
  protected $upstreamPoliciesDataType = 'array';

  
  public function setUpstreamPolicies($upstreamPolicies)
  {
    $this->upstreamPolicies = $upstreamPolicies;
  }
  
  public function getUpstreamPolicies()
  {
    return $this->upstreamPolicies;
  }
}


class_alias(VirtualRepositoryConfig::class, 'Google_Service_ArtifactRegistry_VirtualRepositoryConfig');
