<?php


namespace Google\Service\ArtifactRegistry;

class GoogetArtifact extends \Google\Model
{
  
  public $architecture;
  
  public $name;
  
  public $packageName;

  
  public function setArchitecture($architecture)
  {
    $this->architecture = $architecture;
  }
  
  public function getArchitecture()
  {
    return $this->architecture;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
  }
}


class_alias(GoogetArtifact::class, 'Google_Service_ArtifactRegistry_GoogetArtifact');
