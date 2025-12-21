<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteStorageCardSection extends \Google\Collection
{
  protected $collection_key = 'widgets';
  
  public $collapsible;
  
  public $header;
  
  public $uncollapsibleWidgetsCount;
  protected $widgetsType = AppsDynamiteStorageWidget::class;
  protected $widgetsDataType = 'array';

  
  public function setCollapsible($collapsible)
  {
    $this->collapsible = $collapsible;
  }
  
  public function getCollapsible()
  {
    return $this->collapsible;
  }
  
  public function setHeader($header)
  {
    $this->header = $header;
  }
  
  public function getHeader()
  {
    return $this->header;
  }
  
  public function setUncollapsibleWidgetsCount($uncollapsibleWidgetsCount)
  {
    $this->uncollapsibleWidgetsCount = $uncollapsibleWidgetsCount;
  }
  
  public function getUncollapsibleWidgetsCount()
  {
    return $this->uncollapsibleWidgetsCount;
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


class_alias(AppsDynamiteStorageCardSection::class, 'Google_Service_CloudSearch_AppsDynamiteStorageCardSection');
