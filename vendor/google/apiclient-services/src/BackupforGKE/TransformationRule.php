<?php


namespace Google\Service\BackupforGKE;

class TransformationRule extends \Google\Collection
{
  protected $collection_key = 'fieldActions';
  
  public $description;
  protected $fieldActionsType = TransformationRuleAction::class;
  protected $fieldActionsDataType = 'array';
  protected $resourceFilterType = ResourceFilter::class;
  protected $resourceFilterDataType = '';

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setFieldActions($fieldActions)
  {
    $this->fieldActions = $fieldActions;
  }
  
  public function getFieldActions()
  {
    return $this->fieldActions;
  }
  
  public function setResourceFilter(ResourceFilter $resourceFilter)
  {
    $this->resourceFilter = $resourceFilter;
  }
  
  public function getResourceFilter()
  {
    return $this->resourceFilter;
  }
}


class_alias(TransformationRule::class, 'Google_Service_BackupforGKE_TransformationRule');
