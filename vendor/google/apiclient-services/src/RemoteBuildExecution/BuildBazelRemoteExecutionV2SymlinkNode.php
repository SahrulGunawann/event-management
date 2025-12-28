<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2SymlinkNode extends \Google\Model
{
  public $name;
  protected $nodePropertiesType = BuildBazelRemoteExecutionV2NodeProperties::class;
  protected $nodePropertiesDataType = '';
  public $target;

  public function setName($name)
  {
    $this->name = $name;
  }
  public function getName()
  {
    return $this->name;
  }
  
  public function setNodeProperties(BuildBazelRemoteExecutionV2NodeProperties $nodeProperties)
  {
    $this->nodeProperties = $nodeProperties;
  }
  
  public function getNodeProperties()
  {
    return $this->nodeProperties;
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


class_alias(BuildBazelRemoteExecutionV2SymlinkNode::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2SymlinkNode');
