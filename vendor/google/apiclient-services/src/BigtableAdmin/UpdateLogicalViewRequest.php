<?php


namespace Google\Service\BigtableAdmin;

class UpdateLogicalViewRequest extends \Google\Model
{
  protected $logicalViewType = LogicalView::class;
  protected $logicalViewDataType = '';
  
  public $updateMask;

  
  public function setLogicalView(LogicalView $logicalView)
  {
    $this->logicalView = $logicalView;
  }
  
  public function getLogicalView()
  {
    return $this->logicalView;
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


class_alias(UpdateLogicalViewRequest::class, 'Google_Service_BigtableAdmin_UpdateLogicalViewRequest');
