<?php


namespace Google\Service\Sheets;

class UpdateBordersRequest extends \Google\Model
{
  protected $bottomType = Border::class;
  protected $bottomDataType = '';
  protected $innerHorizontalType = Border::class;
  protected $innerHorizontalDataType = '';
  protected $innerVerticalType = Border::class;
  protected $innerVerticalDataType = '';
  protected $leftType = Border::class;
  protected $leftDataType = '';
  protected $rangeType = GridRange::class;
  protected $rangeDataType = '';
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
  
  public function setInnerHorizontal(Border $innerHorizontal)
  {
    $this->innerHorizontal = $innerHorizontal;
  }
  
  public function getInnerHorizontal()
  {
    return $this->innerHorizontal;
  }
  
  public function setInnerVertical(Border $innerVertical)
  {
    $this->innerVertical = $innerVertical;
  }
  
  public function getInnerVertical()
  {
    return $this->innerVertical;
  }
  
  public function setLeft(Border $left)
  {
    $this->left = $left;
  }
  
  public function getLeft()
  {
    return $this->left;
  }
  
  public function setRange(GridRange $range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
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


class_alias(UpdateBordersRequest::class, 'Google_Service_Sheets_UpdateBordersRequest');
