<?php


namespace Google\Service\OnDemandScanning;

class BinarySourceInfo extends \Google\Model
{
  protected $binaryVersionType = PackageVersion::class;
  protected $binaryVersionDataType = '';
  protected $sourceVersionType = PackageVersion::class;
  protected $sourceVersionDataType = '';

  
  public function setBinaryVersion(PackageVersion $binaryVersion)
  {
    $this->binaryVersion = $binaryVersion;
  }
  
  public function getBinaryVersion()
  {
    return $this->binaryVersion;
  }
  
  public function setSourceVersion(PackageVersion $sourceVersion)
  {
    $this->sourceVersion = $sourceVersion;
  }
  
  public function getSourceVersion()
  {
    return $this->sourceVersion;
  }
}


class_alias(BinarySourceInfo::class, 'Google_Service_OnDemandScanning_BinarySourceInfo');
