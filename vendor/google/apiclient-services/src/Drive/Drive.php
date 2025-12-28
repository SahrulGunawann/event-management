<?php


namespace Google\Service\Drive;

class Drive extends \Google\Model
{
  protected $backgroundImageFileType = DriveBackgroundImageFile::class;
  protected $backgroundImageFileDataType = '';
  
  public $backgroundImageLink;
  protected $capabilitiesType = DriveCapabilities::class;
  protected $capabilitiesDataType = '';
  
  public $colorRgb;
  
  public $createdTime;
  
  public $hidden;
  
  public $id;
  
  public $kind;
  
  public $name;
  
  public $orgUnitId;
  protected $restrictionsType = DriveRestrictions::class;
  protected $restrictionsDataType = '';
  
  public $themeId;

  
  public function setBackgroundImageFile(DriveBackgroundImageFile $backgroundImageFile)
  {
    $this->backgroundImageFile = $backgroundImageFile;
  }
  
  public function getBackgroundImageFile()
  {
    return $this->backgroundImageFile;
  }
  
  public function setBackgroundImageLink($backgroundImageLink)
  {
    $this->backgroundImageLink = $backgroundImageLink;
  }
  
  public function getBackgroundImageLink()
  {
    return $this->backgroundImageLink;
  }
  
  public function setCapabilities(DriveCapabilities $capabilities)
  {
    $this->capabilities = $capabilities;
  }
  
  public function getCapabilities()
  {
    return $this->capabilities;
  }
  
  public function setColorRgb($colorRgb)
  {
    $this->colorRgb = $colorRgb;
  }
  
  public function getColorRgb()
  {
    return $this->colorRgb;
  }
  
  public function setCreatedTime($createdTime)
  {
    $this->createdTime = $createdTime;
  }
  
  public function getCreatedTime()
  {
    return $this->createdTime;
  }
  
  public function setHidden($hidden)
  {
    $this->hidden = $hidden;
  }
  
  public function getHidden()
  {
    return $this->hidden;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOrgUnitId($orgUnitId)
  {
    $this->orgUnitId = $orgUnitId;
  }
  
  public function getOrgUnitId()
  {
    return $this->orgUnitId;
  }
  
  public function setRestrictions(DriveRestrictions $restrictions)
  {
    $this->restrictions = $restrictions;
  }
  
  public function getRestrictions()
  {
    return $this->restrictions;
  }
  
  public function setThemeId($themeId)
  {
    $this->themeId = $themeId;
  }
  
  public function getThemeId()
  {
    return $this->themeId;
  }
}


class_alias(Drive::class, 'Google_Service_Drive_Drive');
