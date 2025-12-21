<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickCardMetadata extends \Google\Model
{
  
  public const CARD_CATEGORY_DEFAULT = 'DEFAULT';
  
  public const CARD_CATEGORY_ANSWER = 'ANSWER';
  
  public const CARD_CATEGORY_KNOWLEDGE = 'KNOWLEDGE';
  
  public const CARD_CATEGORY_HOMEPAGE = 'HOMEPAGE';
  
  public const CHRONOLOGY_UNKNOWN = 'UNKNOWN';
  
  public const CHRONOLOGY_PAST = 'PAST';
  
  public const CHRONOLOGY_RECENTLY_PAST = 'RECENTLY_PAST';
  
  public const CHRONOLOGY_PRESENT = 'PRESENT';
  
  public const CHRONOLOGY_NEAR_FUTURE = 'NEAR_FUTURE';
  
  public const CHRONOLOGY_FUTURE = 'FUTURE';
  
  public const RENDER_MODE_UNKNOWN_RENDER = 'UNKNOWN_RENDER';
  
  public const RENDER_MODE_COLLAPSED = 'COLLAPSED';
  
  public const RENDER_MODE_EXPANDED = 'EXPANDED';
  
  public $cardCategory;
  
  public $cardId;
  
  public $chronology;
  
  public $debugInfo;
  protected $nlpMetadataType = EnterpriseTopazSidekickNlpMetadata::class;
  protected $nlpMetadataDataType = '';
  protected $rankingParamsType = EnterpriseTopazSidekickRankingParams::class;
  protected $rankingParamsDataType = '';
  
  public $renderMode;

  
  public function setCardCategory($cardCategory)
  {
    $this->cardCategory = $cardCategory;
  }
  
  public function getCardCategory()
  {
    return $this->cardCategory;
  }
  
  public function setCardId($cardId)
  {
    $this->cardId = $cardId;
  }
  
  public function getCardId()
  {
    return $this->cardId;
  }
  
  public function setChronology($chronology)
  {
    $this->chronology = $chronology;
  }
  
  public function getChronology()
  {
    return $this->chronology;
  }
  
  public function setDebugInfo($debugInfo)
  {
    $this->debugInfo = $debugInfo;
  }
  
  public function getDebugInfo()
  {
    return $this->debugInfo;
  }
  
  public function setNlpMetadata(EnterpriseTopazSidekickNlpMetadata $nlpMetadata)
  {
    $this->nlpMetadata = $nlpMetadata;
  }
  
  public function getNlpMetadata()
  {
    return $this->nlpMetadata;
  }
  
  public function setRankingParams(EnterpriseTopazSidekickRankingParams $rankingParams)
  {
    $this->rankingParams = $rankingParams;
  }
  
  public function getRankingParams()
  {
    return $this->rankingParams;
  }
  
  public function setRenderMode($renderMode)
  {
    $this->renderMode = $renderMode;
  }
  
  public function getRenderMode()
  {
    return $this->renderMode;
  }
}


class_alias(EnterpriseTopazSidekickCardMetadata::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickCardMetadata');
