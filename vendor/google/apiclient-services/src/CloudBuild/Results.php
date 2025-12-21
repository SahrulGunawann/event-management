<?php


namespace Google\Service\CloudBuild;

class Results extends \Google\Collection
{
  protected $collection_key = 'pythonPackages';
  
  public $artifactManifest;
  protected $artifactTimingType = TimeSpan::class;
  protected $artifactTimingDataType = '';
  
  public $buildStepImages;
  
  public $buildStepOutputs;
  protected $imagesType = BuiltImage::class;
  protected $imagesDataType = 'array';
  protected $mavenArtifactsType = UploadedMavenArtifact::class;
  protected $mavenArtifactsDataType = 'array';
  protected $npmPackagesType = UploadedNpmPackage::class;
  protected $npmPackagesDataType = 'array';
  
  public $numArtifacts;
  protected $pythonPackagesType = UploadedPythonPackage::class;
  protected $pythonPackagesDataType = 'array';

  
  public function setArtifactManifest($artifactManifest)
  {
    $this->artifactManifest = $artifactManifest;
  }
  
  public function getArtifactManifest()
  {
    return $this->artifactManifest;
  }
  
  public function setArtifactTiming(TimeSpan $artifactTiming)
  {
    $this->artifactTiming = $artifactTiming;
  }
  
  public function getArtifactTiming()
  {
    return $this->artifactTiming;
  }
  
  public function setBuildStepImages($buildStepImages)
  {
    $this->buildStepImages = $buildStepImages;
  }
  
  public function getBuildStepImages()
  {
    return $this->buildStepImages;
  }
  
  public function setBuildStepOutputs($buildStepOutputs)
  {
    $this->buildStepOutputs = $buildStepOutputs;
  }
  
  public function getBuildStepOutputs()
  {
    return $this->buildStepOutputs;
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
  
  public function setNumArtifacts($numArtifacts)
  {
    $this->numArtifacts = $numArtifacts;
  }
  
  public function getNumArtifacts()
  {
    return $this->numArtifacts;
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


class_alias(Results::class, 'Google_Service_CloudBuild_Results');
