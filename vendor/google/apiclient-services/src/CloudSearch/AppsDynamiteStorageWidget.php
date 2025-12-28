<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteStorageWidget extends \Google\Model
{
  protected $buttonListType = AppsDynamiteStorageButtonList::class;
  protected $buttonListDataType = '';
  protected $columnsType = AppsDynamiteStorageColumns::class;
  protected $columnsDataType = '';
  protected $dateTimePickerType = AppsDynamiteStorageDateTimePicker::class;
  protected $dateTimePickerDataType = '';
  protected $decoratedTextType = AppsDynamiteStorageDecoratedText::class;
  protected $decoratedTextDataType = '';
  protected $dividerType = AppsDynamiteStorageDivider::class;
  protected $dividerDataType = '';
  protected $gridType = AppsDynamiteStorageGrid::class;
  protected $gridDataType = '';
  
  public $horizontalAlignment;
  protected $imageType = AppsDynamiteStorageImage::class;
  protected $imageDataType = '';
  protected $selectionInputType = AppsDynamiteStorageSelectionInput::class;
  protected $selectionInputDataType = '';
  protected $textInputType = AppsDynamiteStorageTextInput::class;
  protected $textInputDataType = '';
  protected $textParagraphType = AppsDynamiteStorageTextParagraph::class;
  protected $textParagraphDataType = '';

  
  public function setButtonList(AppsDynamiteStorageButtonList $buttonList)
  {
    $this->buttonList = $buttonList;
  }
  
  public function getButtonList()
  {
    return $this->buttonList;
  }
  
  public function setColumns(AppsDynamiteStorageColumns $columns)
  {
    $this->columns = $columns;
  }
  
  public function getColumns()
  {
    return $this->columns;
  }
  
  public function setDateTimePicker(AppsDynamiteStorageDateTimePicker $dateTimePicker)
  {
    $this->dateTimePicker = $dateTimePicker;
  }
  
  public function getDateTimePicker()
  {
    return $this->dateTimePicker;
  }
  
  public function setDecoratedText(AppsDynamiteStorageDecoratedText $decoratedText)
  {
    $this->decoratedText = $decoratedText;
  }
  
  public function getDecoratedText()
  {
    return $this->decoratedText;
  }
  
  public function setDivider(AppsDynamiteStorageDivider $divider)
  {
    $this->divider = $divider;
  }
  
  public function getDivider()
  {
    return $this->divider;
  }
  
  public function setGrid(AppsDynamiteStorageGrid $grid)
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
  
  public function setImage(AppsDynamiteStorageImage $image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setSelectionInput(AppsDynamiteStorageSelectionInput $selectionInput)
  {
    $this->selectionInput = $selectionInput;
  }
  
  public function getSelectionInput()
  {
    return $this->selectionInput;
  }
  
  public function setTextInput(AppsDynamiteStorageTextInput $textInput)
  {
    $this->textInput = $textInput;
  }
  
  public function getTextInput()
  {
    return $this->textInput;
  }
  
  public function setTextParagraph(AppsDynamiteStorageTextParagraph $textParagraph)
  {
    $this->textParagraph = $textParagraph;
  }
  
  public function getTextParagraph()
  {
    return $this->textParagraph;
  }
}


class_alias(AppsDynamiteStorageWidget::class, 'Google_Service_CloudSearch_AppsDynamiteStorageWidget');
