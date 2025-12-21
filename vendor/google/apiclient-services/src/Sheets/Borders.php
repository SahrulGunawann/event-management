<?php


namespace Google\Service\Sheets;

class Borders extends \Google\Model
{
  protected $bottomType = Border::class;
  protected $bottomDataType = '';
  protected $leftType = Border::class;
  protected $leftDataType = '';
  protected $rightType = Border::class;
  protected $rightDataType = '';
  protected $topType = Border::class;
  protected $topDataType = '';

  
  public function setBottom(Border $bottom)
  {
    $this->bottom = $bottom;
  }
  
  public function getBottom()
  {
    return $this->bottom;
  }
  
  public function setLeft(Border $left)
  {
    $this->left = $left;
  }
  
  public function getLeft()
  {
    return $this->left;
  }
  
  public function setRight(Border $right)
  {
    $this->right = $right;
  }
  
  public function getRight()
  {
    return $this->right;
  }
  
  public function setTop(Border $top)
  {
    $this->top = $top;
  }
  
  public function getTop()
  {
    return $this->top;
  }
}


class_alias(Borders::class, 'Google_Service_Sheets_Borders');
