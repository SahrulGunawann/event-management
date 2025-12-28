<?php


namespace Google\Service\CloudSearch;

class GoogleChatV1ContextualAddOnMarkupCardSection extends \Google\Collection
{
  protected $collection_key = 'widgets';
  
  public $header;
  protected $widgetsType = GoogleChatV1WidgetMarkup::class;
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


class_alias(GoogleChatV1ContextualAddOnMarkupCardSection::class, 'Google_Service_CloudSearch_GoogleChatV1ContextualAddOnMarkupCardSection');
