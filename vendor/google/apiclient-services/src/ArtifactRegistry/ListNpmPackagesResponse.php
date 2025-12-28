<?php


namespace Google\Service\ArtifactRegistry;

class ListNpmPackagesResponse extends \Google\Collection
{
  protected $collection_key = 'npmPackages';
  
  public $nextPageToken;
  protected $npmPackagesType = NpmPackage::class;
  protected $npmPackagesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setNpmPackages($npmPackages)
  {
    $this->npmPackages = $npmPackages;
  }
  
  public function getNpmPackages()
  {
    return $this->npmPackages;
  }
}


class_alias(ListNpmPackagesResponse::class, 'Google_Service_ArtifactRegistry_ListNpmPackagesResponse');
