<?php


namespace Google\Service\BigtableAdmin;

class CreateAuthorizedViewRequest extends \Google\Model
{
  protected $authorizedViewType = AuthorizedView::class;
  protected $authorizedViewDataType = '';
  
  public $authorizedViewId;
  
  public $parent;

  
  public function setAuthorizedView(AuthorizedView $authorizedView)
  {
    $this->authorizedView = $authorizedView;
  }
  
  public function getAuthorizedView()
  {
    return $this->authorizedView;
  }
  
  public function setAuthorizedViewId($authorizedViewId)
  {
    $this->authorizedViewId = $authorizedViewId;
  }
  
  public function getAuthorizedViewId()
  {
    return $this->authorizedViewId;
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


class_alias(CreateAuthorizedViewRequest::class, 'Google_Service_BigtableAdmin_CreateAuthorizedViewRequest');
