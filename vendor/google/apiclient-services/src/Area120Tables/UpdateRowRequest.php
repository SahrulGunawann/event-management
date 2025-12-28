<?php


namespace Google\Service\Area120Tables;

class UpdateRowRequest extends \Google\Model
{
  
  public const VIEW_VIEW_UNSPECIFIED = 'VIEW_UNSPECIFIED';
  
  public const VIEW_COLUMN_ID_VIEW = 'COLUMN_ID_VIEW';
  protected $rowType = Row::class;
  protected $rowDataType = '';
  
  public $updateMask;
  
  public $view;

  
  public function setRow(Row $row)
  {
    $this->row = $row;
  }
  
  public function getRow()
  {
    return $this->row;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
  
  public function setView($view)
  {
    $this->view = $view;
  }
  
  public function getView()
  {
    return $this->view;
  }
}


class_alias(UpdateRowRequest::class, 'Google_Service_Area120Tables_UpdateRowRequest');
