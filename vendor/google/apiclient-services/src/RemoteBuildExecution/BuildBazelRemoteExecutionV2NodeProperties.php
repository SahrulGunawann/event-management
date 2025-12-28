<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2NodeProperties extends \Google\Collection
{
  protected $collection_key = 'properties';
  public $mtime;
  protected $propertiesType = BuildBazelRemoteExecutionV2NodeProperty::class;
  protected $propertiesDataType = 'array';
  public $unixMode;

  public function setMtime($mtime)
  {
    $this->mtime = $mtime;
  }
  public function getMtime()
  {
    return $this->mtime;
  }
  
  public function setProperties($properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
  public function setUnixMode($unixMode)
  {
    $this->unixMode = $unixMode;
  }
  public function getUnixMode()
  {
    return $this->unixMode;
  }
}


class_alias(BuildBazelRemoteExecutionV2NodeProperties::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2NodeProperties');
