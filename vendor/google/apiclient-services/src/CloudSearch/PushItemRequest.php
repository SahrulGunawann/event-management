<?php


namespace Google\Service\CloudSearch;

class PushItemRequest extends \Google\Model
{
  
  public $connectorName;
  protected $debugOptionsType = DebugOptions::class;
  protected $debugOptionsDataType = '';
  protected $itemType = PushItem::class;
  protected $itemDataType = '';

  
  public function setConnectorName($connectorName)
  {
    $this->connectorName = $connectorName;
  }
  
  public function getConnectorName()
  {
    return $this->connectorName;
  }
  
  public function setDebugOptions(DebugOptions $debugOptions)
  {
    $this->debugOptions = $debugOptions;
  }
  
  public function getDebugOptions()
  {
    return $this->debugOptions;
  }
  
  public function setItem(PushItem $item)
  {
    $this->item = $item;
  }
  
  public function getItem()
  {
    return $this->item;
  }
}


class_alias(PushItemRequest::class, 'Google_Service_CloudSearch_PushItemRequest');
