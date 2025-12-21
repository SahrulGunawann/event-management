<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1FooterWidget extends \Google\Model
{
  protected $buttonListType = GoogleAppsCardV1ButtonList::class;
  protected $buttonListDataType = '';
  protected $dateTimePickerType = GoogleAppsCardV1DateTimePicker::class;
  protected $dateTimePickerDataType = '';
  protected $decoratedTextType = GoogleAppsCardV1DecoratedText::class;
  protected $decoratedTextDataType = '';
  protected $textInputType = GoogleAppsCardV1TextInput::class;
  protected $textInputDataType = '';
  protected $textParagraphType = GoogleAppsCardV1TextParagraph::class;
  protected $textParagraphDataType = '';

  
  public function setButtonList(GoogleAppsCardV1ButtonList $buttonList)
  {
    $this->buttonList = $buttonList;
  }
  
  public function getButtonList()
  {
    return $this->buttonList;
  }
  
  public function setDateTimePicker(GoogleAppsCardV1DateTimePicker $dateTimePicker)
  {
    $this->dateTimePicker = $dateTimePicker;
  }
  
  public function getDateTimePicker()
  {
    return $this->dateTimePicker;
  }
  
  public function setDecoratedText(GoogleAppsCardV1DecoratedText $decoratedText)
  {
    $this->decoratedText = $decoratedText;
  }
  
  public function getDecoratedText()
  {
    return $this->decoratedText;
  }
  
  public function setTextInput(GoogleAppsCardV1TextInput $textInput)
  {
    $this->textInput = $textInput;
  }
  
  public function getTextInput()
  {
    return $this->textInput;
  }
  
  public function setTextParagraph(GoogleAppsCardV1TextParagraph $textParagraph)
  {
    $this->textParagraph = $textParagraph;
  }
  
  public function getTextParagraph()
  {
    return $this->textParagraph;
  }
}


class_alias(GoogleAppsCardV1FooterWidget::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1FooterWidget');
