<?php


namespace Google\Service\ContainerAnalysis;

class BuildNote extends \Google\Model
{
  
  public $builderVersion;

  
  public function setBuilderVersion($builderVersion)
  {
    $this->builderVersion = $builderVersion;
  }
  
  public function getBuilderVersion()
  {
    return $this->builderVersion;
  }
}


class_alias(BuildNote::class, 'Google_Service_ContainerAnalysis_BuildNote');
