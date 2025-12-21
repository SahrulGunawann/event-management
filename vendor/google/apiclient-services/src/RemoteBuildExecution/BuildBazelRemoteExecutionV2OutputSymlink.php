<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2OutputSymlink extends \Google\Model
{
  protected $nodePropertiesType = BuildBazelRemoteExecutionV2NodeProperties::class;
  protected $nodePropertiesDataType = '';
  public $path;
  public $target;

  
  public function setNodeProperties(BuildBazelRemoteExecutionV2NodeProperties $nodeProperties)
  {
    $this->nodeProperties = $nodeProperties;
  }
  
  public function getNodeProperties()
  {
    return $this->nodeProperties;
  }
  public function setPath($path)
  {
    $this->path = $path;
  }
  public function getPath()
  {
    return $this->path;
  }
  public function setTarget($target)
  {
    $this->target = $target;
  }
  public function getTarget()
  {
    return $this->target;
  }
}


class_alias(BuildBazelRemoteExecutionV2OutputSymlink::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2OutputSymlink');
