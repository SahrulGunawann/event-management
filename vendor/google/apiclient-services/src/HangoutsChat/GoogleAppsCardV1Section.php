<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1Section extends \Google\Collection
{
  protected $collection_key = 'widgets';
  protected $collapseControlType = GoogleAppsCardV1CollapseControl::class;
  protected $collapseControlDataType = '';
  
  public $collapsible;
  
  public $header;
  
  public $id;
  
  public $uncollapsibleWidgetsCount;
  protected $widgetsType = GoogleAppsCardV1Widget::class;
  protected $widgetsDataType = 'array';

  
  public function setCollapseControl(GoogleAppsCardV1CollapseControl $collapseControl)
  {
    $this->collapseControl = $collapseControl;
  }
  
  public function getCollapseControl()
  {
    return $this->collapseControl;
  }
  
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
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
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


class_alias(GoogleAppsCardV1Section::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1Section');
