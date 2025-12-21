<?php


namespace Google\Service\CloudSearch;

class IndexItemRequest extends \Google\Model
{
  
  public const MODE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const MODE_SYNCHRONOUS = 'SYNCHRONOUS';
  
  public const MODE_ASYNCHRONOUS = 'ASYNCHRONOUS';
  
  public $connectorName;
  protected $debugOptionsType = DebugOptions::class;
  protected $debugOptionsDataType = '';
  protected $indexItemOptionsType = IndexItemOptions::class;
  protected $indexItemOptionsDataType = '';
  protected $itemType = Item::class;
  protected $itemDataType = '';
  
  public $mode;

  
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
  
  public function setIndexItemOptions(IndexItemOptions $indexItemOptions)
  {
    $this->indexItemOptions = $indexItemOptions;
  }
  
  public function getIndexItemOptions()
  {
    return $this->indexItemOptions;
  }
  
  public function setItem(Item $item)
  {
    $this->item = $item;
  }
  
  public function getItem()
  {
    return $this->item;
  }
  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
}


class_alias(IndexItemRequest::class, 'Google_Service_CloudSearch_IndexItemRequest');
