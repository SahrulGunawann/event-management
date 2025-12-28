<?php


namespace Google\Service\Sheets;

class Padding extends \Google\Model
{
  
  public $bottom;
  
  public $left;
  
  public $right;
  
  public $top;

  
  public function setBottom($bottom)
  {
    $this->bottom = $bottom;
  }
  
  public function getBottom()
  {
    return $this->bottom;
  }
  
  public function setLeft($left)
  {
    $this->left = $left;
  }
  
  public function getLeft()
  {
    return $this->left;
  }
  
  public function setRight($right)
  {
    $this->right = $right;
  }
  
  public function getRight()
  {
    return $this->right;
  }
  
  public function setTop($top)
  {
    $this->top = $top;
  }
  
  public function getTop()
  {
    return $this->top;
  }
}


class_alias(Padding::class, 'Google_Service_Sheets_Padding');
