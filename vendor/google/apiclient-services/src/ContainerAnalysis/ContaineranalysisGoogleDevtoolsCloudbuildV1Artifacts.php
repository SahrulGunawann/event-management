<?php


namespace Google\Service\ContainerAnalysis;

class ContaineranalysisGoogleDevtoolsCloudbuildV1Artifacts extends \Google\Collection
{
  protected $collection_key = 'pythonPackages';
  protected $goModulesType = ContaineranalysisGoogleDevtoolsCloudbuildV1ArtifactsGoModule::class;
  protected $goModulesDataType = 'array';
  
  public $images;
  protected $mavenArtifactsType = ContaineranalysisGoogleDevtoolsCloudbuildV1ArtifactsMavenArtifact::class;
  protected $mavenArtifactsDataType = 'array';
  protected $npmPackagesType = ContaineranalysisGoogleDevtoolsCloudbuildV1ArtifactsNpmPackage::class;
  protected $npmPackagesDataType = 'array';
  protected $objectsType = ContaineranalysisGoogleDevtoolsCloudbuildV1ArtifactsArtifactObjects::class;
  protected $objectsDataType = '';
  protected $pythonPackagesType = ContaineranalysisGoogleDevtoolsCloudbuildV1ArtifactsPythonPackage::class;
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
  
  public function setObjects(ContaineranalysisGoogleDevtoolsCloudbuildV1ArtifactsArtifactObjects $objects)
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


class_alias(ContaineranalysisGoogleDevtoolsCloudbuildV1Artifacts::class, 'Google_Service_ContainerAnalysis_ContaineranalysisGoogleDevtoolsCloudbuildV1Artifacts');
