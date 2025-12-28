<?php


namespace Google\Service\PagespeedInsights;

class ConfigSettings extends \Google\Model
{
  
  public $channel;
  
  public $emulatedFormFactor;
  
  public $formFactor;
  
  public $locale;
  
  public $onlyCategories;

  
  public function setChannel($channel)
  {
    $this->channel = $channel;
  }
  
  public function getChannel()
  {
    return $this->channel;
  }
  
  public function setEmulatedFormFactor($emulatedFormFactor)
  {
    $this->emulatedFormFactor = $emulatedFormFactor;
  }
  
  public function getEmulatedFormFactor()
  {
    return $this->emulatedFormFactor;
  }
  
  public function setFormFactor($formFactor)
  {
    $this->formFactor = $formFactor;
  }
  
  public function getFormFactor()
  {
    return $this->formFactor;
  }
  
  public function setLocale($locale)
  {
    $this->locale = $locale;
  }
  
  public function getLocale()
  {
    return $this->locale;
  }
  
  public function setOnlyCategories($onlyCategories)
  {
    $this->onlyCategories = $onlyCategories;
  }
  
  public function getOnlyCategories()
  {
    return $this->onlyCategories;
  }
}


class_alias(ConfigSettings::class, 'Google_Service_PagespeedInsights_ConfigSettings');
