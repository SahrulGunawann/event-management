<?php


namespace Google\Service\Compute;

class LicenseCodeLicenseAlias extends \Google\Model
{
  
  public $description;
  
  public $selfLink;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
}


class_alias(LicenseCodeLicenseAlias::class, 'Google_Service_Compute_LicenseCodeLicenseAlias');
