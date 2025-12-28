<?php


namespace Google\Service\CloudSearch;

class GoogleChatV1WidgetMarkup extends \Google\Collection
{
  protected $collection_key = 'buttons';
  protected $buttonsType = GoogleChatV1WidgetMarkupButton::class;
  protected $buttonsDataType = 'array';
  protected $imageType = GoogleChatV1WidgetMarkupImage::class;
  protected $imageDataType = '';
  protected $keyValueType = GoogleChatV1WidgetMarkupKeyValue::class;
  protected $keyValueDataType = '';
  protected $textParagraphType = GoogleChatV1WidgetMarkupTextParagraph::class;
  protected $textParagraphDataType = '';

  
  public function setButtons($buttons)
  {
    $this->buttons = $buttons;
  }
  
  public function getButtons()
  {
    return $this->buttons;
  }
  
  public function setImage(GoogleChatV1WidgetMarkupImage $image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setKeyValue(GoogleChatV1WidgetMarkupKeyValue $keyValue)
  {
    $this->keyValue = $keyValue;
  }
  
  public function getKeyValue()
  {
    return $this->keyValue;
  }
  
  public function setTextParagraph(GoogleChatV1WidgetMarkupTextParagraph $textParagraph)
  {
    $this->textParagraph = $textParagraph;
  }
  
  public function getTextParagraph()
  {
    return $this->textParagraph;
  }
}


class_alias(GoogleChatV1WidgetMarkup::class, 'Google_Service_CloudSearch_GoogleChatV1WidgetMarkup');
