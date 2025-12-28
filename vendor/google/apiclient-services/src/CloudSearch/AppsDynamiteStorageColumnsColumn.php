<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteStorageColumnsColumn extends \Google\Collection
{
  protected $collection_key = 'widgets';
  
  public $horizontalAlignment;
  
  public $horizontalSizeStyle;
  
  public $verticalAlignment;
  protected $widgetsType = AppsDynamiteStorageColumnsColumnWidgets::class;
  protected $widgetsDataType = 'array';

  
  public function setHorizontalAlignment($horizontalAlignment)
  {
    $this->horizontalAlignment = $horizontalAlignment;
  }
  
  public function getHorizontalAlignment()
  {
    return $this->horizontalAlignment;
  }
  
  public function setHorizontalSizeStyle($horizontalSizeStyle)
  {
    $this->horizontalSizeStyle = $horizontalSizeStyle;
  }
  
  public function getHorizontalSizeStyle()
  {
    return $this->horizontalSizeStyle;
  }
  
  public function setVerticalAlignment($verticalAlignment)
  {
    $this->verticalAlignment = $verticalAlignment;
  }
  
  public function getVerticalAlignment()
  {
    return $this->verticalAlignment;
  }
  
  public function setWidgets($widgets)
  {
    $this->widgets = $widgets;
  }
  
  public function getWidgets()
  {
    return $this->widgets;
  }
}


class_alias(AppsDynamiteStorageColumnsColumn::class, 'Google_Service_CloudSearch_AppsDynamiteStorageColumnsColumn');
