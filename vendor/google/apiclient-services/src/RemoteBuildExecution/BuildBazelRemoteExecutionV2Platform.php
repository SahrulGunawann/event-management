<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2Platform extends \Google\Collection
{
  protected $collection_key = 'properties';
  protected $propertiesType = BuildBazelRemoteExecutionV2PlatformProperty::class;
  protected $propertiesDataType = 'array';

  
  public function setProperties($properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
}


class_alias(BuildBazelRemoteExecutionV2Platform::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2Platform');
