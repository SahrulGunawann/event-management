<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2VersionDescription extends \Google\Model
{
  
  public $description;
  
  public $version;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(GooglePrivacyDlpV2VersionDescription::class, 'Google_Service_DLP_GooglePrivacyDlpV2VersionDescription');
