<?php


namespace Google\Service\Dfareporting;

class TagSettings extends \Google\Model
{
  
  public $dynamicTagEnabled;
  
  public $imageTagEnabled;

  
  public function setDynamicTagEnabled($dynamicTagEnabled)
  {
    $this->dynamicTagEnabled = $dynamicTagEnabled;
  }
  
  public function getDynamicTagEnabled()
  {
    return $this->dynamicTagEnabled;
  }
  
  public function setImageTagEnabled($imageTagEnabled)
  {
    $this->imageTagEnabled = $imageTagEnabled;
  }
  
  public function getImageTagEnabled()
  {
    return $this->imageTagEnabled;
  }
}


class_alias(TagSettings::class, 'Google_Service_Dfareporting_TagSettings');
