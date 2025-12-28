<?php


namespace Google\Service\CloudComposer;

class ImageVersion extends \Google\Collection
{
  protected $collection_key = 'supportedPythonVersions';
  
  public $creationDisabled;
  
  public $imageVersionId;
  
  public $isDefault;
  protected $releaseDateType = Date::class;
  protected $releaseDateDataType = '';
  
  public $supportedPythonVersions;
  
  public $upgradeDisabled;

  
  public function setCreationDisabled($creationDisabled)
  {
    $this->creationDisabled = $creationDisabled;
  }
  
  public function getCreationDisabled()
  {
    return $this->creationDisabled;
  }
  
  public function setImageVersionId($imageVersionId)
  {
    $this->imageVersionId = $imageVersionId;
  }
  
  public function getImageVersionId()
  {
    return $this->imageVersionId;
  }
  
  public function setIsDefault($isDefault)
  {
    $this->isDefault = $isDefault;
  }
  
  public function getIsDefault()
  {
    return $this->isDefault;
  }
  
  public function setReleaseDate(Date $releaseDate)
  {
    $this->releaseDate = $releaseDate;
  }
  
  public function getReleaseDate()
  {
    return $this->releaseDate;
  }
  
  public function setSupportedPythonVersions($supportedPythonVersions)
  {
    $this->supportedPythonVersions = $supportedPythonVersions;
  }
  
  public function getSupportedPythonVersions()
  {
    return $this->supportedPythonVersions;
  }
  
  public function setUpgradeDisabled($upgradeDisabled)
  {
    $this->upgradeDisabled = $upgradeDisabled;
  }
  
  public function getUpgradeDisabled()
  {
    return $this->upgradeDisabled;
  }
}


class_alias(ImageVersion::class, 'Google_Service_CloudComposer_ImageVersion');
