<?php


namespace Google\Service\CloudBuild;

class Artifacts extends \Google\Collection
{
  protected $collection_key = 'pythonPackages';
  
  public $images;
  protected $mavenArtifactsType = MavenArtifact::class;
  protected $mavenArtifactsDataType = 'array';
  protected $npmPackagesType = NpmPackage::class;
  protected $npmPackagesDataType = 'array';
  protected $objectsType = ArtifactObjects::class;
  protected $objectsDataType = '';
  protected $pythonPackagesType = PythonPackage::class;
  protected $pythonPackagesDataType = 'array';

  
  public function setImages($images)
  {
    $this->images = $images;
  }
  
  public function getImages()
  {
    return $this->images;
  }
  
  public function setMavenArtifacts($mavenArtifacts)
  {
    $this->mavenArtifacts = $mavenArtifacts;
  }
  
  public function getMavenArtifacts()
  {
    return $this->mavenArtifacts;
  }
  
  public function setNpmPackages($npmPackages)
  {
    $this->npmPackages = $npmPackages;
  }
  
  public function getNpmPackages()
  {
    return $this->npmPackages;
  }
  
  public function setObjects(ArtifactObjects $objects)
  {
    $this->objects = $objects;
  }
  
  public function getObjects()
  {
    return $this->objects;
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


class_alias(Artifacts::class, 'Google_Service_CloudBuild_Artifacts');
