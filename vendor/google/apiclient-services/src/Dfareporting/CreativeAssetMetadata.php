<?php


namespace Google\Service\Dfareporting;

class CreativeAssetMetadata extends \Google\Collection
{
  protected $collection_key = 'warnedValidationRules';
  protected $assetIdentifierType = CreativeAssetId::class;
  protected $assetIdentifierDataType = '';
  protected $clickTagsType = ClickTag::class;
  protected $clickTagsDataType = 'array';
  protected $counterCustomEventsType = CreativeCustomEvent::class;
  protected $counterCustomEventsDataType = 'array';
  
  public $detectedFeatures;
  protected $exitCustomEventsType = CreativeCustomEvent::class;
  protected $exitCustomEventsDataType = 'array';
  
  public $id;
  protected $idDimensionValueType = DimensionValue::class;
  protected $idDimensionValueDataType = '';
  
  public $kind;
  
  public $richMedia;
  protected $timerCustomEventsType = CreativeCustomEvent::class;
  protected $timerCustomEventsDataType = 'array';
  
  public $warnedValidationRules;

  
  public function setAssetIdentifier(CreativeAssetId $assetIdentifier)
  {
    $this->assetIdentifier = $assetIdentifier;
  }
  
  public function getAssetIdentifier()
  {
    return $this->assetIdentifier;
  }
  
  public function setClickTags($clickTags)
  {
    $this->clickTags = $clickTags;
  }
  
  public function getClickTags()
  {
    return $this->clickTags;
  }
  
  public function setCounterCustomEvents($counterCustomEvents)
  {
    $this->counterCustomEvents = $counterCustomEvents;
  }
  
  public function getCounterCustomEvents()
  {
    return $this->counterCustomEvents;
  }
  
  public function setDetectedFeatures($detectedFeatures)
  {
    $this->detectedFeatures = $detectedFeatures;
  }
  
  public function getDetectedFeatures()
  {
    return $this->detectedFeatures;
  }
  
  public function setExitCustomEvents($exitCustomEvents)
  {
    $this->exitCustomEvents = $exitCustomEvents;
  }
  
  public function getExitCustomEvents()
  {
    return $this->exitCustomEvents;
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
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setRichMedia($richMedia)
  {
    $this->richMedia = $richMedia;
  }
  
  public function getRichMedia()
  {
    return $this->richMedia;
  }
  
  public function setTimerCustomEvents($timerCustomEvents)
  {
    $this->timerCustomEvents = $timerCustomEvents;
  }
  
  public function getTimerCustomEvents()
  {
    return $this->timerCustomEvents;
  }
  
  public function setWarnedValidationRules($warnedValidationRules)
  {
    $this->warnedValidationRules = $warnedValidationRules;
  }
  
  public function getWarnedValidationRules()
  {
    return $this->warnedValidationRules;
  }
}


class_alias(CreativeAssetMetadata::class, 'Google_Service_Dfareporting_CreativeAssetMetadata');
