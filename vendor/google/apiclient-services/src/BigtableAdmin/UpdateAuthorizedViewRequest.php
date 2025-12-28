<?php


namespace Google\Service\BigtableAdmin;

class UpdateAuthorizedViewRequest extends \Google\Model
{
  protected $authorizedViewType = AuthorizedView::class;
  protected $authorizedViewDataType = '';
  
  public $ignoreWarnings;
  
  public $updateMask;

  
  public function setAuthorizedView(AuthorizedView $authorizedView)
  {
    $this->authorizedView = $authorizedView;
  }
  
  public function getAuthorizedView()
  {
    return $this->authorizedView;
  }
  
  public function setIgnoreWarnings($ignoreWarnings)
  {
    $this->ignoreWarnings = $ignoreWarnings;
  }
  
  public function getIgnoreWarnings()
  {
    return $this->ignoreWarnings;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(UpdateAuthorizedViewRequest::class, 'Google_Service_BigtableAdmin_UpdateAuthorizedViewRequest');
