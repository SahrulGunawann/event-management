<?php


namespace Google\Service\ArtifactRegistry;

class ImageManifest extends \Google\Collection
{
  protected $collection_key = 'osFeatures';
  
  public $architecture;
  
  public $digest;
  
  public $mediaType;
  
  public $os;
  
  public $osFeatures;
  
  public $osVersion;
  
  public $variant;

  
  public function setArchitecture($architecture)
  {
    $this->architecture = $architecture;
  }
  
  public function getArchitecture()
  {
    return $this->architecture;
  }
  
  public function setDigest($digest)
  {
    $this->digest = $digest;
  }
  
  public function getDigest()
  {
    return $this->digest;
  }
  
  public function setMediaType($mediaType)
  {
    $this->mediaType = $mediaType;
  }
  
  public function getMediaType()
  {
    return $this->mediaType;
  }
  
  public function setOs($os)
  {
    $this->os = $os;
  }
  
  public function getOs()
  {
    return $this->os;
  }
  
  public function setOsFeatures($osFeatures)
  {
    $this->osFeatures = $osFeatures;
  }
  
  public function getOsFeatures()
  {
    return $this->osFeatures;
  }
  
  public function setOsVersion($osVersion)
  {
    $this->osVersion = $osVersion;
  }
  
  public function getOsVersion()
  {
    return $this->osVersion;
  }
  
  public function setVariant($variant)
  {
    $this->variant = $variant;
  }
  
  public function getVariant()
  {
    return $this->variant;
  }
}


class_alias(ImageManifest::class, 'Google_Service_ArtifactRegistry_ImageManifest');
