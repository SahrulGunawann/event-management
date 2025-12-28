<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1SelectionInput extends \Google\Collection
{
  
  public const TYPE_CHECK_BOX = 'CHECK_BOX';
  
  public const TYPE_RADIO_BUTTON = 'RADIO_BUTTON';
  
  public const TYPE_SWITCH = 'SWITCH';
  
  public const TYPE_DROPDOWN = 'DROPDOWN';
  
  public const TYPE_MULTI_SELECT = 'MULTI_SELECT';
  protected $collection_key = 'items';
  protected $dataSourceConfigsType = GoogleAppsCardV1DataSourceConfig::class;
  protected $dataSourceConfigsDataType = 'array';
  protected $externalDataSourceType = GoogleAppsCardV1Action::class;
  protected $externalDataSourceDataType = '';
  
  public $hintText;
  protected $itemsType = GoogleAppsCardV1SelectionItem::class;
  protected $itemsDataType = 'array';
  
  public $label;
  
  public $multiSelectMaxSelectedItems;
  
  public $multiSelectMinQueryLength;
  
  public $name;
  protected $onChangeActionType = GoogleAppsCardV1Action::class;
  protected $onChangeActionDataType = '';
  protected $platformDataSourceType = GoogleAppsCardV1PlatformDataSource::class;
  protected $platformDataSourceDataType = '';
  
  public $type;

  
  public function setDataSourceConfigs($dataSourceConfigs)
  {
    $this->dataSourceConfigs = $dataSourceConfigs;
  }
  
  public function getDataSourceConfigs()
  {
    return $this->dataSourceConfigs;
  }
  
  public function setExternalDataSource(GoogleAppsCardV1Action $externalDataSource)
  {
    $this->externalDataSource = $externalDataSource;
  }
  
  public function getExternalDataSource()
  {
    return $this->externalDataSource;
  }
  
  public function setHintText($hintText)
  {
    $this->hintText = $hintText;
  }
  
  public function getHintText()
  {
    return $this->hintText;
  }
  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
  
  public function setMultiSelectMaxSelectedItems($multiSelectMaxSelectedItems)
  {
    $this->multiSelectMaxSelectedItems = $multiSelectMaxSelectedItems;
  }
  
  public function getMultiSelectMaxSelectedItems()
  {
    return $this->multiSelectMaxSelectedItems;
  }
  
  public function setMultiSelectMinQueryLength($multiSelectMinQueryLength)
  {
    $this->multiSelectMinQueryLength = $multiSelectMinQueryLength;
  }
  
  public function getMultiSelectMinQueryLength()
  {
    return $this->multiSelectMinQueryLength;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOnChangeAction(GoogleAppsCardV1Action $onChangeAction)
  {
    $this->onChangeAction = $onChangeAction;
  }
  
  public function getOnChangeAction()
  {
    return $this->onChangeAction;
  }
  
  public function setPlatformDataSource(GoogleAppsCardV1PlatformDataSource $platformDataSource)
  {
    $this->platformDataSource = $platformDataSource;
  }
  
  public function getPlatformDataSource()
  {
    return $this->platformDataSource;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleAppsCardV1SelectionInput::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1SelectionInput');
