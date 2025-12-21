<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteStorageColumnsColumnWidgets extends \Google\Model
{
  protected $buttonListType = AppsDynamiteStorageButtonList::class;
  protected $buttonListDataType = '';
  protected $dateTimePickerType = AppsDynamiteStorageDateTimePicker::class;
  protected $dateTimePickerDataType = '';
  protected $decoratedTextType = AppsDynamiteStorageDecoratedText::class;
  protected $decoratedTextDataType = '';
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


class_alias(AppsDynamiteStorageColumnsColumnWidgets::class, 'Google_Service_CloudSearch_AppsDynamiteStorageColumnsColumnWidgets');
