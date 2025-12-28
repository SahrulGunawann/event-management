<?php


namespace Google\Service\CloudAsset;

class GoogleCloudAssetV1DeniedAccessDenyDetail extends \Google\Collection
{
  protected $collection_key = 'resources';
  protected $accessesType = GoogleCloudAssetV1DeniedAccessAccess::class;
  protected $accessesDataType = 'array';
  protected $denyRuleType = GoogleIamV2DenyRule::class;
  protected $denyRuleDataType = '';
  
  public $fullyDenied;
  protected $identitiesType = GoogleCloudAssetV1DeniedAccessIdentity::class;
  protected $identitiesDataType = 'array';
  protected $resourcesType = GoogleCloudAssetV1DeniedAccessResource::class;
  protected $resourcesDataType = 'array';

  
  public function setAccesses($accesses)
  {
    $this->accesses = $accesses;
  }
  
  public function getAccesses()
  {
    return $this->accesses;
  }
  
  public function setDenyRule(GoogleIamV2DenyRule $denyRule)
  {
    $this->denyRule = $denyRule;
  }
  
  public function getDenyRule()
  {
    return $this->denyRule;
  }
  
  public function setFullyDenied($fullyDenied)
  {
    $this->fullyDenied = $fullyDenied;
  }
  
  public function getFullyDenied()
  {
    return $this->fullyDenied;
  }
  
  public function setIdentities($identities)
  {
    $this->identities = $identities;
  }
  
  public function getIdentities()
  {
    return $this->identities;
  }
  
  public function setResources($resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
  }
}


class_alias(GoogleCloudAssetV1DeniedAccessDenyDetail::class, 'Google_Service_CloudAsset_GoogleCloudAssetV1DeniedAccessDenyDetail');
