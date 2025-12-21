<?php


namespace Google\Service\Slides;

class TableRowProperties extends \Google\Model
{
  protected $minRowHeightType = Dimension::class;
  protected $minRowHeightDataType = '';

  
  public function setMinRowHeight(Dimension $minRowHeight)
  {
    $this->minRowHeight = $minRowHeight;
  }
  
  public function getMinRowHeight()
  {
    return $this->minRowHeight;
  }
}


class_alias(TableRowProperties::class, 'Google_Service_Slides_TableRowProperties');
