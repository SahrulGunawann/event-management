<?php


namespace Google\Service\Compute;

class NodeTemplatesScopedList extends \Google\Collection
{
  protected $collection_key = 'nodeTemplates';
  protected $nodeTemplatesType = NodeTemplate::class;
  protected $nodeTemplatesDataType = 'array';
  protected $warningType = NodeTemplatesScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setNodeTemplates($nodeTemplates)
  {
    $this->nodeTemplates = $nodeTemplates;
  }
  
  public function getNodeTemplates()
  {
    return $this->nodeTemplates;
  }
  
  public function setWarning(NodeTemplatesScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(NodeTemplatesScopedList::class, 'Google_Service_Compute_NodeTemplatesScopedList');
