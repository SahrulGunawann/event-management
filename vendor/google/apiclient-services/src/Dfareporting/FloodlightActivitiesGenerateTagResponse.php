<?php


namespace Google\Service\Dfareporting;

class FloodlightActivitiesGenerateTagResponse extends \Google\Model
{
  
  public $floodlightActivityTag;
  
  public $globalSiteTagGlobalSnippet;
  
  public $kind;

  
  public function setFloodlightActivityTag($floodlightActivityTag)
  {
    $this->floodlightActivityTag = $floodlightActivityTag;
  }
  
  public function getFloodlightActivityTag()
  {
    return $this->floodlightActivityTag;
  }
  
  public function setGlobalSiteTagGlobalSnippet($globalSiteTagGlobalSnippet)
  {
    $this->globalSiteTagGlobalSnippet = $globalSiteTagGlobalSnippet;
  }
  
  public function getGlobalSiteTagGlobalSnippet()
  {
    return $this->globalSiteTagGlobalSnippet;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(FloodlightActivitiesGenerateTagResponse::class, 'Google_Service_Dfareporting_FloodlightActivitiesGenerateTagResponse');
