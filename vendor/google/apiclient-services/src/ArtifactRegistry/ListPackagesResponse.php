<?php


namespace Google\Service\ArtifactRegistry;

class ListPackagesResponse extends \Google\Collection
{
  protected $collection_key = 'packages';
  
  public $nextPageToken;
  protected $packagesType = Package::class;
  protected $packagesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPackages($packages)
  {
    $this->packages = $packages;
  }
  
  public function getPackages()
  {
    return $this->packages;
  }
}


class_alias(ListPackagesResponse::class, 'Google_Service_ArtifactRegistry_ListPackagesResponse');
