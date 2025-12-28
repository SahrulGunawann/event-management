<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedColumnsColumnWidgets extends \Google\Model
{
  protected $buttonListType = AppsDynamiteSharedButtonList::class;
  protected $buttonListDataType = '';
  public $buttonList;
  protected $dateTimePickerType = AppsDynamiteSharedDateTimePicker::class;
  protected $dateTimePickerDataType = '';
  public $dateTimePicker;
  protected $decoratedTextType = AppsDynamiteSharedDecoratedText::class;
  protected $decoratedTextDataType = '';
  public $decoratedText;
  protected $imageType = AppsDynamiteSharedImage::class;
  protected $imageDataType = '';
  public $image;
  protected $selectionInputType = AppsDynamiteSharedSelectionInput::class;
  protected $selectionInputDataType = '';
  public $selectionInput;
  protected $textInputType = AppsDynamiteSharedTextInput::class;
  protected $textInputDataType = '';
  public $textInput;
  protected $textParagraphType = AppsDynamiteSharedTextParagraph::class;
  protected $textParagraphDataType = '';
  public $textParagraph;

  
  public function setButtonList(AppsDynamiteSharedButtonList $buttonList)
  {
    $this->buttonList = $buttonList;
  }
  
  public function getButtonList()
  {
    return $this->buttonList;
  }
  
  public function setDateTimePicker(AppsDynamiteSharedDateTimePicker $dateTimePicker)
  {
    $this->dateTimePicker = $dateTimePicker;
  }
  
  public function getDateTimePicker()
  {
    return $this->dateTimePicker;
  }
  
  public function setDecoratedText(AppsDynamiteSharedDecoratedText $decoratedText)
  {
    $this->decoratedText = $decoratedText;
  }
  
  public function getDecoratedText()
  {
    return $this->decoratedText;
  }
  
  public function setImage(AppsDynamiteSharedImage $image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setSelectionInput(AppsDynamiteSharedSelectionInput $selectionInput)
  {
    $this->selectionInput = $selectionInput;
  }
  
  public function getSelectionInput()
  {
    return $this->selectionInput;
  }
  
  public function setTextInput(AppsDynamiteSharedTextInput $textInput)
  {
    $this->textInput = $textInput;
  }
  
  public function getTextInput()
  {
    return $this->textInput;
  }
  
  public function setTextParagraph(AppsDynamiteSharedTextParagraph $textParagraph)
  {
    $this->textParagraph = $textParagraph;
  }
  
  public function getTextParagraph()
  {
    return $this->textParagraph;
  }
}


class_alias(AppsDynamiteSharedColumnsColumnWidgets::class, 'Google_Service_CloudSearch_AppsDynamiteSharedColumnsColumnWidgets');
