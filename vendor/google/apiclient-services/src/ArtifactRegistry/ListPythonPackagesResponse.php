<?php


namespace Google\Service\ArtifactRegistry;

class ListPythonPackagesResponse extends \Google\Collection
{
  protected $collection_key = 'pythonPackages';
  
  public $nextPageToken;
  protected $pythonPackagesType = PythonPackage::class;
  protected $pythonPackagesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPythonPackages($pythonPackages)
  {
    $this->pythonPackages = $pythonPackages;
  }
  
  public function getPythonPackages()
  {
    return $this->pythonPackages;
  }
}


class_alias(ListPythonPackagesResponse::class, 'Google_Service_ArtifactRegistry_ListPythonPackagesResponse');
