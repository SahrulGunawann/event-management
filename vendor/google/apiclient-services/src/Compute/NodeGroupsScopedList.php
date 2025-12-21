<?php


namespace Google\Service\Compute;

class NodeGroupsScopedList extends \Google\Collection
{
  protected $collection_key = 'nodeGroups';
  protected $nodeGroupsType = NodeGroup::class;
  protected $nodeGroupsDataType = 'array';
  protected $warningType = NodeGroupsScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setNodeGroups($nodeGroups)
  {
    $this->nodeGroups = $nodeGroups;
  }
  
  public function getNodeGroups()
  {
    return $this->nodeGroups;
  }
  
  public function setWarning(NodeGroupsScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(NodeGroupsScopedList::class, 'Google_Service_Compute_NodeGroupsScopedList');
