<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1CarouselCard extends \Google\Collection
{
  protected $collection_key = 'widgets';
  protected $footerWidgetsType = GoogleAppsCardV1NestedWidget::class;
  protected $footerWidgetsDataType = 'array';
  protected $widgetsType = GoogleAppsCardV1NestedWidget::class;
  protected $widgetsDataType = 'array';

  
  public function setFooterWidgets($footerWidgets)
  {
    $this->footerWidgets = $footerWidgets;
  }
  
  public function getFooterWidgets()
  {
    return $this->footerWidgets;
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


class_alias(GoogleAppsCardV1CarouselCard::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1CarouselCard');
