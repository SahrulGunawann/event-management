<?php


namespace Google\Service\BigtableAdmin;

class CreateMaterializedViewRequest extends \Google\Model
{
  protected $materializedViewType = MaterializedView::class;
  protected $materializedViewDataType = '';
  
  public $materializedViewId;
  
  public $parent;

  
  public function setMaterializedView(MaterializedView $materializedView)
  {
    $this->materializedView = $materializedView;
  }
  
  public function getMaterializedView()
  {
    return $this->materializedView;
  }
  
  public function setMaterializedViewId($materializedViewId)
  {
    $this->materializedViewId = $materializedViewId;
  }
  
  public function getMaterializedViewId()
  {
    return $this->materializedViewId;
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


class_alias(CreateMaterializedViewRequest::class, 'Google_Service_BigtableAdmin_CreateMaterializedViewRequest');
