<?php


namespace Google\Service\BigtableAdmin;

class CreateLogicalViewRequest extends \Google\Model
{
  protected $logicalViewType = LogicalView::class;
  protected $logicalViewDataType = '';
  
  public $logicalViewId;
  
  public $parent;

  
  public function setLogicalView(LogicalView $logicalView)
  {
    $this->logicalView = $logicalView;
  }
  
  public function getLogicalView()
  {
    return $this->logicalView;
  }
  
  public function setLogicalViewId($logicalViewId)
  {
    $this->logicalViewId = $logicalViewId;
  }
  
  public function getLogicalViewId()
  {
    return $this->logicalViewId;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
}


class_alias(CreateLogicalViewRequest::class, 'Google_Service_BigtableAdmin_CreateLogicalViewRequest');
