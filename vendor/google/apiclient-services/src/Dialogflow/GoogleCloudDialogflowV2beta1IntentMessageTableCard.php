<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1IntentMessageTableCard extends \Google\Collection
{
  protected $collection_key = 'rows';
  protected $buttonsType = GoogleCloudDialogflowV2beta1IntentMessageBasicCardButton::class;
  protected $buttonsDataType = 'array';
  protected $columnPropertiesType = GoogleCloudDialogflowV2beta1IntentMessageColumnProperties::class;
  protected $columnPropertiesDataType = 'array';
  protected $imageType = GoogleCloudDialogflowV2beta1IntentMessageImage::class;
  protected $imageDataType = '';
  protected $rowsType = GoogleCloudDialogflowV2beta1IntentMessageTableCardRow::class;
  protected $rowsDataType = 'array';
  
  public $subtitle;
  
  public $title;

  
  public function setButtons($buttons)
  {
    $this->buttons = $buttons;
  }
  
  public function getButtons()
  {
    return $this->buttons;
  }
  
  public function setColumnProperties($columnProperties)
  {
    $this->columnProperties = $columnProperties;
  }
  
  public function getColumnProperties()
  {
    return $this->columnProperties;
  }
  
  public function setImage(GoogleCloudDialogflowV2beta1IntentMessageImage $image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setRows($rows)
  {
    $this->rows = $rows;
  }
  
  public function getRows()
  {
    return $this->rows;
  }
  
  public function setSubtitle($subtitle)
  {
    $this->subtitle = $subtitle;
  }
  
  public function getSubtitle()
  {
    return $this->subtitle;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(GoogleCloudDialogflowV2beta1IntentMessageTableCard::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1IntentMessageTableCard');
