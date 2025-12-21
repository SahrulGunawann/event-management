<?php


namespace Google\Service\Dataproc;

class AuxiliaryNodeGroup extends \Google\Model
{
  protected $nodeGroupType = NodeGroup::class;
  protected $nodeGroupDataType = '';
  
  public $nodeGroupId;

  
  public function setNodeGroup(NodeGroup $nodeGroup)
  {
    $this->nodeGroup = $nodeGroup;
  }
  
  public function getNodeGroup()
  {
    return $this->nodeGroup;
  }
  
  public function setNodeGroupId($nodeGroupId)
  {
    $this->nodeGroupId = $nodeGroupId;
  }
  
  public function getNodeGroupId()
  {
    return $this->nodeGroupId;
  }
}


class_alias(AuxiliaryNodeGroup::class, 'Google_Service_Dataproc_AuxiliaryNodeGroup');
