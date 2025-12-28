<?php


namespace Google\Service\CloudAsset;

class GoogleCloudAssetV1IdentityList extends \Google\Collection
{
  protected $collection_key = 'identities';
  protected $groupEdgesType = GoogleCloudAssetV1Edge::class;
  protected $groupEdgesDataType = 'array';
  protected $identitiesType = GoogleCloudAssetV1Identity::class;
  protected $identitiesDataType = 'array';

  
  public function setGroupEdges($groupEdges)
  {
    $this->groupEdges = $groupEdges;
  }
  
  public function getGroupEdges()
  {
    return $this->groupEdges;
  }
  
  public function setIdentities($identities)
  {
    $this->identities = $identities;
  }
  
  public function getIdentities()
  {
    return $this->identities;
  }
}


class_alias(GoogleCloudAssetV1IdentityList::class, 'Google_Service_CloudAsset_GoogleCloudAssetV1IdentityList');
