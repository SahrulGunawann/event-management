<?php


namespace Google\Service\CloudSearch;

class WidgetMarkup extends \Google\Collection
{
  protected $collection_key = 'buttons';
  protected $buttonsType = Button::class;
  protected $buttonsDataType = 'array';
  protected $dateTimePickerType = DateTimePicker::class;
  protected $dateTimePickerDataType = '';
  protected $dividerType = Divider::class;
  protected $dividerDataType = '';
  protected $gridType = Grid::class;
  protected $gridDataType = '';
  
  public $horizontalAlignment;
  protected $imageType = Image::class;
  protected $imageDataType = '';
  protected $imageKeyValueType = ImageKeyValue::class;
  protected $imageKeyValueDataType = '';
  protected $keyValueType = KeyValue::class;
  protected $keyValueDataType = '';
  protected $menuType = Menu::class;
  protected $menuDataType = '';
  protected $selectionControlType = SelectionControl::class;
  protected $selectionControlDataType = '';
  protected $textFieldType = TextField::class;
  protected $textFieldDataType = '';
  protected $textKeyValueType = TextKeyValue::class;
  protected $textKeyValueDataType = '';
  protected $textParagraphType = TextParagraph::class;
  protected $textParagraphDataType = '';

  
  public function setButtons($buttons)
  {
    $this->buttons = $buttons;
  }
  
  public function getButtons()
  {
    return $this->buttons;
  }
  
  public function setDateTimePicker(DateTimePicker $dateTimePicker)
  {
    $this->dateTimePicker = $dateTimePicker;
  }
  
  public function getDateTimePicker()
  {
    return $this->dateTimePicker;
  }
  
  public function setDivider(Divider $divider)
  {
    $this->divider = $divider;
  }
  
  public function getDivider()
  {
    return $this->divider;
  }
  
  public function setGrid(Grid $grid)
  {
    $this->grid = $grid;
  }
  
  public function getGrid()
  {
    return $this->grid;
  }
  
  public function setHorizontalAlignment($horizontalAlignment)
  {
    $this->horizontalAlignment = $horizontalAlignment;
  }
  
  public function getHorizontalAlignment()
  {
    return $this->horizontalAlignment;
  }
  
  public function setImage(Image $image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setImageKeyValue(ImageKeyValue $imageKeyValue)
  {
    $this->imageKeyValue = $imageKeyValue;
  }
  
  public function getImageKeyValue()
  {
    return $this->imageKeyValue;
  }
  
  public function setKeyValue(KeyValue $keyValue)
  {
    $this->keyValue = $keyValue;
  }
  
  public function getKeyValue()
  {
    return $this->keyValue;
  }
  
  public function setMenu(Menu $menu)
  {
    $this->menu = $menu;
  }
  
  public function getMenu()
  {
    return $this->menu;
  }
  
  public function setSelectionControl(SelectionControl $selectionControl)
  {
    $this->selectionControl = $selectionControl;
  }
  
  public function getSelectionControl()
  {
    return $this->selectionControl;
  }
  
  public function setTextField(TextField $textField)
  {
    $this->textField = $textField;
  }
  
  public function getTextField()
  {
    return $this->textField;
  }
  
  public function setTextKeyValue(TextKeyValue $textKeyValue)
  {
    $this->textKeyValue = $textKeyValue;
  }
  
  public function getTextKeyValue()
  {
    return $this->textKeyValue;
  }
  
  public function setTextParagraph(TextParagraph $textParagraph)
  {
    $this->textParagraph = $textParagraph;
  }
  
  public function getTextParagraph()
  {
    return $this->textParagraph;
  }
}


class_alias(WidgetMarkup::class, 'Google_Service_CloudSearch_WidgetMarkup');
