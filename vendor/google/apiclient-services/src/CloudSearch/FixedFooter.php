<?php


namespace Google\Service\CloudSearch;

class FixedFooter extends \Google\Collection
{
  protected $collection_key = 'buttons';
  protected $buttonsType = Button::class;
  protected $buttonsDataType = 'array';
  protected $primaryButtonType = TextButton::class;
  protected $primaryButtonDataType = '';
  protected $secondaryButtonType = TextButton::class;
  protected $secondaryButtonDataType = '';

  
  public function setButtons($buttons)
  {
    $this->buttons = $buttons;
  }
  
  public function getButtons()
  {
    return $this->buttons;
  }
  
  public function setPrimaryButton(TextButton $primaryButton)
  {
    $this->primaryButton = $primaryButton;
  }
  
  public function getPrimaryButton()
  {
    return $this->primaryButton;
  }
  
  public function setSecondaryButton(TextButton $secondaryButton)
  {
    $this->secondaryButton = $secondaryButton;
  }
  
  public function getSecondaryButton()
  {
    return $this->secondaryButton;
  }
}


class_alias(FixedFooter::class, 'Google_Service_CloudSearch_FixedFooter');
