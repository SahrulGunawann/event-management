<?php


namespace Google\Service\AndroidPublisher;

class SystemApkOptions extends \Google\Model
{
  
  public $rotated;
  
  public $uncompressedDexFiles;
  
  public $uncompressedNativeLibraries;

  
  public function setRotated($rotated)
  {
    $this->rotated = $rotated;
  }
  
  public function getRotated()
  {
    return $this->rotated;
  }
  
  public function setUncompressedDexFiles($uncompressedDexFiles)
  {
    $this->uncompressedDexFiles = $uncompressedDexFiles;
  }
  
  public function getUncompressedDexFiles()
  {
    return $this->uncompressedDexFiles;
  }
  
  public function setUncompressedNativeLibraries($uncompressedNativeLibraries)
  {
    $this->uncompressedNativeLibraries = $uncompressedNativeLibraries;
  }
  
  public function getUncompressedNativeLibraries()
  {
    return $this->uncompressedNativeLibraries;
  }
}


class_alias(SystemApkOptions::class, 'Google_Service_AndroidPublisher_SystemApkOptions');
