<?php


namespace Google\Service\CloudSearch;

class Section extends \Google\Collection
{
  protected $collection_key = 'widgets';
  
  public $collapsable;
  
  public $description;
  
  public $numUncollapsableWidgets;
  protected $widgetsType = WidgetMarkup::class;
  protected $widgetsDataType = 'array';

  
  public function setCollapsable($collapsable)
  {
    $this->collapsable = $collapsable;
  }
  
  public function getCollapsable()
  {
    return $this->collapsable;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setNumUncollapsableWidgets($numUncollapsableWidgets)
  {
    $this->numUncollapsableWidgets = $numUncollapsableWidgets;
  }
  
  public function getNumUncollapsableWidgets()
  {
    return $this->numUncollapsableWidgets;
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


class_alias(Section::class, 'Google_Service_CloudSearch_Section');
