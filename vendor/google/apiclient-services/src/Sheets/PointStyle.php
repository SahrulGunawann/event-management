<?php


namespace Google\Service\Sheets;

class PointStyle extends \Google\Model
{
  
  public const SHAPE_POINT_SHAPE_UNSPECIFIED = 'POINT_SHAPE_UNSPECIFIED';
  
  public const SHAPE_CIRCLE = 'CIRCLE';
  
  public const SHAPE_DIAMOND = 'DIAMOND';
  
  public const SHAPE_HEXAGON = 'HEXAGON';
  
  public const SHAPE_PENTAGON = 'PENTAGON';
  
  public const SHAPE_SQUARE = 'SQUARE';
  
  public const SHAPE_STAR = 'STAR';
  
  public const SHAPE_TRIANGLE = 'TRIANGLE';
  
  public const SHAPE_X_MARK = 'X_MARK';
  
  public $shape;
  
  public $size;

  
  public function setShape($shape)
  {
    $this->shape = $shape;
  }
  
  public function getShape()
  {
    return $this->shape;
  }
  public function setSize($size)
  {
    $this->size = $size;
  }
  public function getSize()
  {
    return $this->size;
  }
}


class_alias(PointStyle::class, 'Google_Service_Sheets_PointStyle');
