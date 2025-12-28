<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2InfoTypeDescription extends \Google\Collection
{
  protected $collection_key = 'versions';
  protected $categoriesType = GooglePrivacyDlpV2InfoTypeCategory::class;
  protected $categoriesDataType = 'array';
  
  public $description;
  
  public $displayName;
  
  public $example;
  protected $locationSupportType = GooglePrivacyDlpV2LocationSupport::class;
  protected $locationSupportDataType = '';
  
  public $name;
  protected $sensitivityScoreType = GooglePrivacyDlpV2SensitivityScore::class;
  protected $sensitivityScoreDataType = '';
  
  public $specificInfoTypes;
  
  public $supportedBy;
  protected $versionsType = GooglePrivacyDlpV2VersionDescription::class;
  protected $versionsDataType = 'array';

  
  public function setCategories($categories)
  {
    $this->categories = $categories;
  }
  
  public function getCategories()
  {
    return $this->categories;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setExample($example)
  {
    $this->example = $example;
  }
  
  public function getExample()
  {
    return $this->example;
  }
  
  public function setLocationSupport(GooglePrivacyDlpV2LocationSupport $locationSupport)
  {
    $this->locationSupport = $locationSupport;
  }
  
  public function getLocationSupport()
  {
    return $this->locationSupport;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSensitivityScore(GooglePrivacyDlpV2SensitivityScore $sensitivityScore)
  {
    $this->sensitivityScore = $sensitivityScore;
  }
  
  public function getSensitivityScore()
  {
    return $this->sensitivityScore;
  }
  
  public function setSpecificInfoTypes($specificInfoTypes)
  {
    $this->specificInfoTypes = $specificInfoTypes;
  }
  
  public function getSpecificInfoTypes()
  {
    return $this->specificInfoTypes;
  }
  
  public function setSupportedBy($supportedBy)
  {
    $this->supportedBy = $supportedBy;
  }
  
  public function getSupportedBy()
  {
    return $this->supportedBy;
  }
  
  public function setVersions($versions)
  {
    $this->versions = $versions;
  }
  
  public function getVersions()
  {
    return $this->versions;
  }
}


class_alias(GooglePrivacyDlpV2InfoTypeDescription::class, 'Google_Service_DLP_GooglePrivacyDlpV2InfoTypeDescription');
