<?php


namespace Google\Service\Dfareporting;

class Site extends \Google\Collection
{
  protected $collection_key = 'siteContacts';
  
  public $accountId;
  
  public $adServingPlatformId;
  
  public $approved;
  
  public $directorySiteId;
  protected $directorySiteIdDimensionValueType = DimensionValue::class;
  protected $directorySiteIdDimensionValueDataType = '';
  
  public $id;
  protected $idDimensionValueType = DimensionValue::class;
  protected $idDimensionValueDataType = '';
  
  public $keyName;
  
  public $kind;
  
  public $name;
  protected $siteContactsType = SiteContact::class;
  protected $siteContactsDataType = 'array';
  protected $siteSettingsType = SiteSettings::class;
  protected $siteSettingsDataType = '';
  
  public $subaccountId;
  protected $videoSettingsType = SiteVideoSettings::class;
  protected $videoSettingsDataType = '';

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setAdServingPlatformId($adServingPlatformId)
  {
    $this->adServingPlatformId = $adServingPlatformId;
  }
  
  public function getAdServingPlatformId()
  {
    return $this->adServingPlatformId;
  }
  
  public function setApproved($approved)
  {
    $this->approved = $approved;
  }
  
  public function getApproved()
  {
    return $this->approved;
  }
  
  public function setDirectorySiteId($directorySiteId)
  {
    $this->directorySiteId = $directorySiteId;
  }
  
  public function getDirectorySiteId()
  {
    return $this->directorySiteId;
  }
  
  public function setDirectorySiteIdDimensionValue(DimensionValue $directorySiteIdDimensionValue)
  {
    $this->directorySiteIdDimensionValue = $directorySiteIdDimensionValue;
  }
  
  public function getDirectorySiteIdDimensionValue()
  {
    return $this->directorySiteIdDimensionValue;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIdDimensionValue(DimensionValue $idDimensionValue)
  {
    $this->idDimensionValue = $idDimensionValue;
  }
  
  public function getIdDimensionValue()
  {
    return $this->idDimensionValue;
  }
  
  public function setKeyName($keyName)
  {
    $this->keyName = $keyName;
  }
  
  public function getKeyName()
  {
    return $this->keyName;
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
  
  public function setSiteContacts($siteContacts)
  {
    $this->siteContacts = $siteContacts;
  }
  
  public function getSiteContacts()
  {
    return $this->siteContacts;
  }
  
  public function setSiteSettings(SiteSettings $siteSettings)
  {
    $this->siteSettings = $siteSettings;
  }
  
  public function getSiteSettings()
  {
    return $this->siteSettings;
  }
  
  public function setSubaccountId($subaccountId)
  {
    $this->subaccountId = $subaccountId;
  }
  
  public function getSubaccountId()
  {
    return $this->subaccountId;
  }
  
  public function setVideoSettings(SiteVideoSettings $videoSettings)
  {
    $this->videoSettings = $videoSettings;
  }
  
  public function getVideoSettings()
  {
    return $this->videoSettings;
  }
}


class_alias(Site::class, 'Google_Service_Dfareporting_Site');
