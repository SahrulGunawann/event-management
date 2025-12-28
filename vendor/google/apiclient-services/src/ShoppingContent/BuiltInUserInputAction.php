<?php


namespace Google\Service\ShoppingContent;

class BuiltInUserInputAction extends \Google\Collection
{
  protected $collection_key = 'flows';
  
  public $actionContext;
  protected $flowsType = ActionFlow::class;
  protected $flowsDataType = 'array';

  
  public function setActionContext($actionContext)
  {
    $this->actionContext = $actionContext;
  }
  
  public function getActionContext()
  {
    return $this->actionContext;
  }
  
  public function setFlows($flows)
  {
    $this->flows = $flows;
  }
  
  public function getFlows()
  {
    return $this->flows;
  }
}


class_alias(BuiltInUserInputAction::class, 'Google_Service_ShoppingContent_BuiltInUserInputAction');
