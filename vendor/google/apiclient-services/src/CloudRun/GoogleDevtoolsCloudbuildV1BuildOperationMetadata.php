<?php


namespace Google\Service\CloudRun;

class GoogleDevtoolsCloudbuildV1BuildOperationMetadata extends \Google\Model
{
  protected $buildType = GoogleDevtoolsCloudbuildV1Build::class;
  protected $buildDataType = '';

  
  public function setBuild(GoogleDevtoolsCloudbuildV1Build $build)
  {
    $this->build = $build;
  }
  
  public function getBuild()
  {
    return $this->build;
  }
}


class_alias(GoogleDevtoolsCloudbuildV1BuildOperationMetadata::class, 'Google_Service_CloudRun_GoogleDevtoolsCloudbuildV1BuildOperationMetadata');
