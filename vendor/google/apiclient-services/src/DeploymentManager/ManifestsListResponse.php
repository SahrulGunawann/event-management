<?php


namespace Google\Service\DeploymentManager;

class ManifestsListResponse extends \Google\Collection
{
  protected $collection_key = 'manifests';
  protected $manifestsType = Manifest::class;
  protected $manifestsDataType = 'array';
  
  public $nextPageToken;

  
  public function setManifests($manifests)
  {
    $this->manifests = $manifests;
  }
  
  public function getManifests()
  {
    return $this->manifests;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ManifestsListResponse::class, 'Google_Service_DeploymentManager_ManifestsListResponse');
