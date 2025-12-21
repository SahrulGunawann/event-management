<?php


namespace Google\Service\ShoppingContent;

class InsertCheckoutSettingsRequest extends \Google\Model
{
  protected $uriSettingsType = UrlSettings::class;
  protected $uriSettingsDataType = '';

  
  public function setUriSettings(UrlSettings $uriSettings)
  {
    $this->uriSettings = $uriSettings;
  }
  
  public function getUriSettings()
  {
    return $this->uriSettings;
  }
}


class_alias(InsertCheckoutSettingsRequest::class, 'Google_Service_ShoppingContent_InsertCheckoutSettingsRequest');
