<?php


namespace Google\Service\CloudRun;

class GoogleDevtoolsCloudbuildV1Artifacts extends \Google\Collection
{
  protected $collection_key = 'pythonPackages';
  protected $goModulesType = GoogleDevtoolsCloudbuildV1GoModule::class;
  protected $goModulesDataType = 'array';
  
  public $images;
  protected $mavenArtifactsType = GoogleDevtoolsCloudbuildV1MavenArtifact::class;
  protected $mavenArtifactsDataType = 'array';
  protected $npmPackagesType = GoogleDevtoolsCloudbuildV1NpmPackage::class;
  protected $npmPackagesDataType = 'array';
  protected $objectsType = GoogleDevtoolsCloudbuildV1ArtifactObjects::class;
  protected $objectsDataType = '';
  protected $pythonPackagesType = GoogleDevtoolsCloudbuildV1PythonPackage::class;
  protected $pythonPackagesDataType = 'array';

  
  public function setGoModules($goModules)
  {
    $this->goModules = $goModules;
  }
  
  public function getGoModules()
  {
    return $this->goModules;
  }
  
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
  
  public function setObjects(GoogleDevtoolsCloudbuildV1ArtifactObjects $objects)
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


class_alias(GoogleDevtoolsCloudbuildV1Artifacts::class, 'Google_Service_CloudRun_GoogleDevtoolsCloudbuildV1Artifacts');
