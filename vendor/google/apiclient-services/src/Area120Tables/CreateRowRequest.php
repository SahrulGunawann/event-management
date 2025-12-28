<?php


namespace Google\Service\Area120Tables;

class CreateRowRequest extends \Google\Model
{
  
  public const VIEW_VIEW_UNSPECIFIED = 'VIEW_UNSPECIFIED';
  
  public const VIEW_COLUMN_ID_VIEW = 'COLUMN_ID_VIEW';
  
  public $parent;
  protected $rowType = Row::class;
  protected $rowDataType = '';
  
  public $view;

  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setRow(Row $row)
  {
    $this->row = $row;
  }
  
  public function getRow()
  {
    return $this->row;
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


class_alias(CreateRowRequest::class, 'Google_Service_Area120Tables_CreateRowRequest');
