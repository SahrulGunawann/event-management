<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1CardFixedFooter extends \Google\Model
{
  protected $primaryButtonType = GoogleAppsCardV1Button::class;
  protected $primaryButtonDataType = '';
  protected $secondaryButtonType = GoogleAppsCardV1Button::class;
  protected $secondaryButtonDataType = '';

  
  public function setPrimaryButton(GoogleAppsCardV1Button $primaryButton)
  {
    $this->primaryButton = $primaryButton;
  }
  
  public function getPrimaryButton()
  {
    return $this->primaryButton;
  }
  
  public function setSecondaryButton(GoogleAppsCardV1Button $secondaryButton)
  {
    $this->secondaryButton = $secondaryButton;
  }
  
  public function getSecondaryButton()
  {
    return $this->secondaryButton;
  }
}


class_alias(GoogleAppsCardV1CardFixedFooter::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1CardFixedFooter');
