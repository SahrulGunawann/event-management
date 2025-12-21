<?php


namespace Google\Service\CloudSearch;

class GoogleChatV1WidgetMarkupKeyValue extends \Google\Model
{
  
  public $bottomLabel;
  protected $buttonType = GoogleChatV1WidgetMarkupButton::class;
  protected $buttonDataType = '';
  
  public $content;
  
  public $contentMultiline;
  
  public $icon;
  
  public $iconUrl;
  protected $onClickType = GoogleChatV1WidgetMarkupOnClick::class;
  protected $onClickDataType = '';
  
  public $topLabel;

  
  public function setBottomLabel($bottomLabel)
  {
    $this->bottomLabel = $bottomLabel;
  }
  
  public function getBottomLabel()
  {
    return $this->bottomLabel;
  }
  
  public function setButton(GoogleChatV1WidgetMarkupButton $button)
  {
    $this->button = $button;
  }
  
  public function getButton()
  {
    return $this->button;
  }
  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setContentMultiline($contentMultiline)
  {
    $this->contentMultiline = $contentMultiline;
  }
  
  public function getContentMultiline()
  {
    return $this->contentMultiline;
  }
  
  public function setIcon($icon)
  {
    $this->icon = $icon;
  }
  
  public function getIcon()
  {
    return $this->icon;
  }
  
  public function setIconUrl($iconUrl)
  {
    $this->iconUrl = $iconUrl;
  }
  
  public function getIconUrl()
  {
    return $this->iconUrl;
  }
  
  public function setOnClick(GoogleChatV1WidgetMarkupOnClick $onClick)
  {
    $this->onClick = $onClick;
  }
  
  public function getOnClick()
  {
    return $this->onClick;
  }
  
  public function setTopLabel($topLabel)
  {
    $this->topLabel = $topLabel;
  }
  
  public function getTopLabel()
  {
    return $this->topLabel;
  }
}


class_alias(GoogleChatV1WidgetMarkupKeyValue::class, 'Google_Service_CloudSearch_GoogleChatV1WidgetMarkupKeyValue');
