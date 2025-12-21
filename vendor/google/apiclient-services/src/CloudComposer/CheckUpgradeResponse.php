<?php


namespace Google\Service\CloudComposer;

class CheckUpgradeResponse extends \Google\Collection
{
  
  public const CONTAINS_PYPI_MODULES_CONFLICT_CONFLICT_RESULT_UNSPECIFIED = 'CONFLICT_RESULT_UNSPECIFIED';
  
  public const CONTAINS_PYPI_MODULES_CONFLICT_CONFLICT = 'CONFLICT';
  
  public const CONTAINS_PYPI_MODULES_CONFLICT_NO_CONFLICT = 'NO_CONFLICT';
  protected $collection_key = 'configConflicts';
  
  public $buildLogUri;
  protected $configConflictsType = ConfigConflict::class;
  protected $configConflictsDataType = 'array';
  
  public $containsPypiModulesConflict;
  
  public $imageVersion;
  
  public $pypiConflictBuildLogExtract;
  
  public $pypiDependencies;

  
  public function setBuildLogUri($buildLogUri)
  {
    $this->buildLogUri = $buildLogUri;
  }
  
  public function getBuildLogUri()
  {
    return $this->buildLogUri;
  }
  
  public function setConfigConflicts($configConflicts)
  {
    $this->configConflicts = $configConflicts;
  }
  
  public function getConfigConflicts()
  {
    return $this->configConflicts;
  }
  
  public function setContainsPypiModulesConflict($containsPypiModulesConflict)
  {
    $this->containsPypiModulesConflict = $containsPypiModulesConflict;
  }
  
  public function getContainsPypiModulesConflict()
  {
    return $this->containsPypiModulesConflict;
  }
  
  public function setImageVersion($imageVersion)
  {
    $this->imageVersion = $imageVersion;
  }
  
  public function getImageVersion()
  {
    return $this->imageVersion;
  }
  
  public function setPypiConflictBuildLogExtract($pypiConflictBuildLogExtract)
  {
    $this->pypiConflictBuildLogExtract = $pypiConflictBuildLogExtract;
  }
  
  public function getPypiConflictBuildLogExtract()
  {
    return $this->pypiConflictBuildLogExtract;
  }
  
  public function setPypiDependencies($pypiDependencies)
  {
    $this->pypiDependencies = $pypiDependencies;
  }
  
  public function getPypiDependencies()
  {
    return $this->pypiDependencies;
  }
}


class_alias(CheckUpgradeResponse::class, 'Google_Service_CloudComposer_CheckUpgradeResponse');
