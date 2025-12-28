<?php


namespace Google\Service\OSConfig;

class InventoryWindowsApplication extends \Google\Model
{
  
  public $displayName;
  
  public $displayVersion;
  
  public $helpLink;
  protected $installDateType = Date::class;
  protected $installDateDataType = '';
  
  public $publisher;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setDisplayVersion($displayVersion)
  {
    $this->displayVersion = $displayVersion;
  }
  
  public function getDisplayVersion()
  {
    return $this->displayVersion;
  }
  
  public function setHelpLink($helpLink)
  {
    $this->helpLink = $helpLink;
  }
  
  public function getHelpLink()
  {
    return $this->helpLink;
  }
  
  public function setInstallDate(Date $installDate)
  {
    $this->installDate = $installDate;
  }
  
  public function getInstallDate()
  {
    return $this->installDate;
  }
  
  public function setPublisher($publisher)
  {
    $this->publisher = $publisher;
  }
  
  public function getPublisher()
  {
    return $this->publisher;
  }
}


class_alias(InventoryWindowsApplication::class, 'Google_Service_OSConfig_InventoryWindowsApplication');
