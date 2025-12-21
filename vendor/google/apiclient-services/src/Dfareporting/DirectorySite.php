<?php


namespace Google\Service\Dfareporting;

class DirectorySite extends \Google\Collection
{
  protected $collection_key = 'interstitialTagFormats';
  
  public $id;
  protected $idDimensionValueType = DimensionValue::class;
  protected $idDimensionValueDataType = '';
  
  public $inpageTagFormats;
  
  public $interstitialTagFormats;
  
  public $kind;
  
  public $name;
  
  public $publisherSpecificationId;
  protected $settingsType = DirectorySiteSettings::class;
  protected $settingsDataType = '';
  
  public $url;

  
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
  
  public function setInpageTagFormats($inpageTagFormats)
  {
    $this->inpageTagFormats = $inpageTagFormats;
  }
  
  public function getInpageTagFormats()
  {
    return $this->inpageTagFormats;
  }
  
  public function setInterstitialTagFormats($interstitialTagFormats)
  {
    $this->interstitialTagFormats = $interstitialTagFormats;
  }
  
  public function getInterstitialTagFormats()
  {
    return $this->interstitialTagFormats;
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
  
  public function setPublisherSpecificationId($publisherSpecificationId)
  {
    $this->publisherSpecificationId = $publisherSpecificationId;
  }
  
  public function getPublisherSpecificationId()
  {
    return $this->publisherSpecificationId;
  }
  
  public function setSettings(DirectorySiteSettings $settings)
  {
    $this->settings = $settings;
  }
  
  public function getSettings()
  {
    return $this->settings;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(DirectorySite::class, 'Google_Service_Dfareporting_DirectorySite');
