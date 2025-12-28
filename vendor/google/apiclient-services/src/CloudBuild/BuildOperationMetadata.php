<?php


namespace Google\Service\CloudBuild;

class BuildOperationMetadata extends \Google\Model
{
  protected $buildType = Build::class;
  protected $buildDataType = '';

  
  public function setBuild(Build $build)
  {
    $this->build = $build;
  }
  
  public function getBuild()
  {
    return $this->build;
  }
}


class_alias(BuildOperationMetadata::class, 'Google_Service_CloudBuild_BuildOperationMetadata');
