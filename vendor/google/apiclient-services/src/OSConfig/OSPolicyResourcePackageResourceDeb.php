<?php


namespace Google\Service\OSConfig;

class OSPolicyResourcePackageResourceDeb extends \Google\Model
{
  
  public $pullDeps;
  protected $sourceType = OSPolicyResourceFile::class;
  protected $sourceDataType = '';

  
  public function setPullDeps($pullDeps)
  {
    $this->pullDeps = $pullDeps;
  }
  
  public function getPullDeps()
  {
    return $this->pullDeps;
  }
  
  public function setSource(OSPolicyResourceFile $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(OSPolicyResourcePackageResourceDeb::class, 'Google_Service_OSConfig_OSPolicyResourcePackageResourceDeb');
