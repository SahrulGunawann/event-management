<?php


namespace Google\Service\HangoutsChat;

class Section extends \Google\Collection
{
  protected $collection_key = 'widgets';
  
  public $header;
  protected $widgetsType = WidgetMarkup::class;
  protected $widgetsDataType = 'array';

  
  public function setHeader($header)
  {
    $this->header = $header;
  }
  
  public function getHeader()
  {
    return $this->header;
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


class_alias(Section::class, 'Google_Service_HangoutsChat_Section');
