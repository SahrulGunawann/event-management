<?php


namespace Google\Service\ContainerAnalysis;

class Distribution extends \Google\Model
{
  
  public const ARCHITECTURE_ARCHITECTURE_UNSPECIFIED = 'ARCHITECTURE_UNSPECIFIED';
  
  public const ARCHITECTURE_X86 = 'X86';
  
  public const ARCHITECTURE_X64 = 'X64';
  
  public $architecture;
  
  public $cpeUri;
  
  public $description;
  protected $latestVersionType = Version::class;
  protected $latestVersionDataType = '';
  
  public $maintainer;
  
  public $url;

  
  public function setArchitecture($architecture)
  {
    $this->architecture = $architecture;
  }
  
  public function getArchitecture()
  {
    return $this->architecture;
  }
  
  public function setCpeUri($cpeUri)
  {
    $this->cpeUri = $cpeUri;
  }
  
  public function getCpeUri()
  {
    return $this->cpeUri;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setLatestVersion(Version $latestVersion)
  {
    $this->latestVersion = $latestVersion;
  }
  
  public function getLatestVersion()
  {
    return $this->latestVersion;
  }
  
  public function setMaintainer($maintainer)
  {
    $this->maintainer = $maintainer;
  }
  
  public function getMaintainer()
  {
    return $this->maintainer;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(Distribution::class, 'Google_Service_ContainerAnalysis_Distribution');
