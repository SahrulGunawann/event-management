<?php


namespace Google\Service\Compute;

class NodeTypesScopedList extends \Google\Collection
{
  protected $collection_key = 'nodeTypes';
  protected $nodeTypesType = NodeType::class;
  protected $nodeTypesDataType = 'array';
  protected $warningType = NodeTypesScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setNodeTypes($nodeTypes)
  {
    $this->nodeTypes = $nodeTypes;
  }
  
  public function getNodeTypes()
  {
    return $this->nodeTypes;
  }
  
  public function setWarning(NodeTypesScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(NodeTypesScopedList::class, 'Google_Service_Compute_NodeTypesScopedList');
